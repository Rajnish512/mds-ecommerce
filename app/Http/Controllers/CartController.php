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
            return $this->reply($request, "{$product->name} is out of stock.", false);
        }

        $already = $this->cart->raw()[$product->id] ?? 0;
        $limit = min($product->stock, (int) config('store.max_quantity_per_item'));
        if ($already + $qty > $limit) {
            $qty = max(0, $limit - $already);
            if ($qty === 0) {
                if ($request->input('buy_now')) {
                    return redirect()->route('checkout.show');
                }

                return $this->reply($request, "You already have the maximum quantity of {$product->name} in your bag.", false);
            }
        }

        $this->cart->add($product, $qty);

        if ($request->input('buy_now')) {
            return redirect()->route('checkout.show');
        }

        return $this->reply($request, "Added {$product->name} to your bag.", true);
    }

    /** JSON for the in-page "add to bag", a redirect with a flash message otherwise. */
    private function reply(Request $request, string $message, bool $ok)
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message, 'count' => $this->cart->count()], $ok ? 200 : 422);
        }

        return back()->with($ok ? 'success' : 'error', $message);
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
