<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class OrderController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:200',
            'customer_email' => 'required|email|max:200',
            'customer_phone' => 'nullable|string|max:30',
            'shipping_address' => 'required|string|max:1000',
            'notes' => 'nullable|string|max:2000',
        ]);

        $cart = $this->cartService->resolveCart($request);
        $items = $cart->items()->with('product')->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.show')->with('error', 'Ваш кошик порожній');
        }

        $order = DB::transaction(function () use ($validated, $cart, $items, $request) {
            $total = 0;

            $order = Order::create([
                'user_id' => $request->user()?->id,
                'status' => 'pending',
                'total' => 0,
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'shipping_address' => $validated['shipping_address'],
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                if (!$item->product || !$item->product->is_active) {
                    continue;
                }

                $lineTotal = $item->product->price * $item->quantity;
                $total += $lineTotal;

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'product_price' => $item->product->price,
                    'size' => $item->size,
                    'quantity' => $item->quantity,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            $order->update(['total' => $total]);

            $cart->delete();

            return $order;
        });

        if (!$request->user()) {
            $request->session()->put('last_order_email', $validated['customer_email']);
        }

        return redirect()->route('orders.confirmation', $order)->with('success', 'Замовлення успішно оформлено!');
    }

    public function confirmation(Request $request, Order $order): Response
    {
        // Auth users can see their own orders
        if ($request->user()) {
            abort_unless($order->user_id === $request->user()->id, 403);
        } else {
            // Guest: verify email matches session
            $lastEmail = $request->session()->get('last_order_email');
            abort_unless($lastEmail === $order->customer_email, 403);
        }

        $order->load('items');

        return Inertia::render('Shop/OrderConfirmation', [
            'order' => $this->transformOrder($order),
        ]);
    }

    public function show(Request $request, Order $order): Response
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        $order->load('items.product');

        return Inertia::render('Orders/Show', [
            'order' => $this->transformOrder($order),
        ]);
    }

    private function transformOrder(Order $order): array
    {
        return [
            'id' => $order->id,
            'status' => $order->status,
            'total' => $order->total,
            'total_formatted' => number_format($order->total / 100, 0, '.', ' ') . ' ₴',
            'customer_name' => $order->customer_name,
            'customer_email' => $order->customer_email,
            'customer_phone' => $order->customer_phone,
            'shipping_address' => $order->shipping_address,
            'notes' => $order->notes,
            'created_at' => $order->created_at->format('d.m.Y H:i'),
            'items' => $order->items->map(fn ($item) => [
                'id' => $item->id,
                'product_slug' => $item->product?->slug,
                'product_name' => $item->product_name,
                'product_price' => $item->product_price,
                'product_price_formatted' => number_format($item->product_price / 100, 0, '.', ' ') . ' ₴',
                'size' => $item->size,
                'quantity' => $item->quantity,
                'subtotal_formatted' => number_format($item->product_price * $item->quantity / 100, 0, '.', ' ') . ' ₴',
            ])->all(),
        ];
    }

    public function index(Request $request): Response
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return Inertia::render('Orders/Index', [
            'orders' => $orders->through(fn ($order) => [
                'id' => $order->id,
                'status' => $order->status,
                'status_label' => match ($order->status) {
                    'pending' => 'Очікує',
                    'processing' => 'В обробці',
                    'shipped' => 'Відправлено',
                    'completed' => 'Виконано',
                    'cancelled' => 'Скасовано',
                    default => $order->status,
                },
                'total' => $order->total,
                'total_formatted' => number_format($order->total / 100, 0, '.', ' ') . ' ₴',
                'items_count' => $order->items_count,
                'created_at' => $order->created_at->format('d.m.Y H:i'),
            ]),
        ]);
    }
}
