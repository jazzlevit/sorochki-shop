<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function show(Request $request): Response
    {
        $cart = $this->cartService->resolveCart($request);
        $items = $cart->items()->with(['product.images'])->get()->map(fn ($item) => [
            'id' => $item->id,
            'quantity' => $item->quantity,
            'size' => $item->size,
            'product' => $item->product ? [
                'id' => $item->product->id,
                'name' => $item->product->name,
                'slug' => $item->product->slug,
                'price' => $item->product->price,
                'price_formatted' => number_format($item->product->price / 100, 0, '.', ' ') . ' ₴',
                'stock' => $item->product->stock,
                'pack_quantity' => $item->product->pack_quantity ?? 1,
                'cover_image' => $item->product->images->first()
                    ? asset('storage/' . $item->product->images->first()->path)
                    : null,
            ] : null,
            'subtotal' => $item->product ? $item->product->price * $item->quantity : 0,
            'subtotal_formatted' => $item->product
                ? number_format($item->product->price * $item->quantity / 100, 0, '.', ' ') . ' ₴'
                : '0 ₴',
        ]);

        $total = $items->sum('subtotal');

        return Inertia::render('Shop/Cart', [
            'items' => $items,
            'total' => $total,
            'total_formatted' => number_format($total / 100, 0, '.', ' ') . ' ₴',
        ]);
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'size' => 'nullable|string|max:10',
            'quantity' => 'integer|min:1|max:99',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if (!$product->is_active || $product->stock <= 0) {
            return back()->with('error', 'Цей товар недоступний');
        }

        $cart = $this->cartService->resolveCart($request);

        $existing = $cart->items()
            ->where('product_id', $product->id)
            ->where('size', $validated['size'] ?? null)
            ->first();

        if ($existing) {
            $newQty = $existing->quantity + ($validated['quantity'] ?? 1);
            $existing->update(['quantity' => min($newQty, $product->stock)]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'size' => $validated['size'] ?? null,
                'quantity' => min($validated['quantity'] ?? 1, $product->stock),
            ]);
        }

        return back()->with('success', 'Товар додано до кошика!');
    }

    public function update(Request $request, CartItem $item)
    {
        $this->authorizeCartItem($request, $item);

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $item->update(['quantity' => min($validated['quantity'], $item->product->stock)]);

        return back();
    }

    public function remove(Request $request, CartItem $item)
    {
        $this->authorizeCartItem($request, $item);
        $item->delete();

        return back()->with('success', 'Товар видалено з кошика');
    }

    private function authorizeCartItem(Request $request, CartItem $item): void
    {
        $cart = $this->cartService->resolveCart($request);
        abort_unless($item->cart_id === $cart->id, 403);
    }
}
