<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private Cart $cart) {}

    public function show()
    {
        ['lines' => $lines, 'notices' => $notices] = $this->cart->lines();
        $notices = array_values(array_unique([...session('cart_notices', []), ...$notices]));
        $totals = Cart::totals($lines);

        return view('store.cart', compact('lines', 'notices', 'totals'));
    }

    public function add(Request $request, Product $product)
    {
        $product->load('category');
        if (! $product->isVisible()) {
            abort(404);
        }

        $data = $request->validate(['quantity' => 'nullable|integer|min:1|max:' . config('store.max_quantity_per_item')]);
        $qty = (int) ($data['quantity'] ?? 1);

        if (! $product->inStock()) {
            return back()->with('error', "{$product->name} is out of stock.");
        }

        $already = $this->cart->raw()[$product->id] ?? 0;
        $limit = min($product->stock, (int) config('store.max_quantity_per_item'));
        if ($already + $qty > $limit) {
            $qty = max(0, $limit - $already);
            if ($qty === 0) {
                return back()->with('error', "You already have the maximum quantity of {$product->name} in your bag.");
            }
        }

        $this->cart->add($product, $qty);

        if ($request->input('buy_now')) {
            return redirect()->route('checkout.show');
        }

        return back()->with('success', "Added {$product->name} to your bag.");
    }

    public function update(Request $request, int $productId)
    {
        $data = $request->validate(['quantity' => 'required|integer|min:0|max:' . config('store.max_quantity_per_item')]);
        $this->cart->update($productId, (int) $data['quantity']);

        return redirect()->route('cart.show');
    }

    public function remove(int $productId)
    {
        $this->cart->remove($productId);

        return redirect()->route('cart.show')->with('success', 'Item removed from your bag.');
    }
}
