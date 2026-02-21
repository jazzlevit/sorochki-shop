<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CheckoutController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index(Request $request): Response
    {
        $cart = $this->cartService->resolveCart($request);
        $items = $cart->items()->with(['product.images'])->get();

        if ($items->isEmpty()) {
            return Inertia::render('Shop/Checkout', [
                'items' => [],
                'total' => 0,
                'total_formatted' => '0 ₴',
                'user' => $request->user(),
            ]);
        }

        $transformedItems = $items->map(fn ($item) => [
            'id' => $item->id,
            'quantity' => $item->quantity,
            'size' => $item->size,
            'product' => $item->product ? [
                'id' => $item->product->id,
                'name' => $item->product->name,
                'price' => $item->product->price,
                'price_formatted' => number_format($item->product->price / 100, 0, '.', ' ') . ' ₴',
                'cover_image' => $item->product->images->first()
                    ? asset('storage/' . $item->product->images->first()->path)
                    : null,
            ] : null,
            'subtotal' => $item->product ? $item->product->price * $item->quantity : 0,
            'subtotal_formatted' => $item->product
                ? number_format($item->product->price * $item->quantity / 100, 0, '.', ' ') . ' ₴'
                : '0 ₴',
        ]);

        $total = $transformedItems->sum('subtotal');

        return Inertia::render('Shop/Checkout', [
            'items' => $transformedItems,
            'total' => $total,
            'total_formatted' => number_format($total / 100, 0, '.', ' ') . ' ₴',
            'user' => $request->user() ? [
                'name' => $request->user()->name,
                'email' => $request->user()->email,
            ] : null,
        ]);
    }
}
