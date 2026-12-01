<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PlaceOrder
{
    /**
     * Create a cash-on-delivery order from the cart. Stock is checked and
     * reduced inside one transaction with the product rows locked, so two
     * customers can never buy the last unit twice.
     *
     * @param  array<int,int>  $items  product id => quantity
     */
    public function handle(array $items, array $customer): Order
    {
        if (! $items) {
            throw ValidationException::withMessages(['cart' => 'Your bag is empty.']);
        }

        return DB::transaction(function () use ($items, $customer) {
            $products = Product::with('category')
                ->whereIn('id', array_keys($items))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $max = (int) config('store.max_quantity_per_item');
            $lines = [];
            foreach ($items as $id => $qty) {
                $product = $products->get($id);
                $qty = (int) $qty;
                if (! $product || ! $product->isVisible()) {
                    throw ValidationException::withMessages(['cart' => 'An item in your bag is no longer available. Please review your bag.']);
                }
                if ($qty < 1 || $qty > $max || $qty > $product->stock) {
                    throw ValidationException::withMessages(['cart' => "Only {$product->stock} × {$product->name} left in stock. Please update your bag."]);
                }
                $lines[] = [$product, $qty, round((float) $product->price * $qty, 2)];
            }

            $subtotal = round(array_sum(array_column($lines, 2)), 2);
            $shipping = $subtotal >= (float) config('store.free_shipping_minimum') ? 0.0 : (float) config('store.shipping_fee');

            $order = Order::create([
                ...$customer,
                'order_number' => $this->newOrderNumber(),
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'total' => round($subtotal + $shipping, 2),
                'payment_method' => 'cod',
                'status' => 'pending',
            ]);

            foreach ($lines as [$product, $qty, $lineTotal]) {
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'price' => $product->price,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ]);
                $product->decrement('stock', $qty);
            }

            return $order;
        });
    }

    /** Put stock back when an order is cancelled. */
    public static function restock(Order $order): void
    {
        foreach ($order->items as $item) {
            if ($item->product_id) {
                Product::whereKey($item->product_id)->increment('stock', $item->quantity);
            }
        }
    }

    private function newOrderNumber(): string
    {
        do {
            $number = 'MDS' . now()->format('ymd') . strtoupper(Str::random(5));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}
