<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Session cart. Stores only product id => quantity; prices and stock are
 * always read fresh from the database so the cart can never show stale data.
 */
class Cart
{
    private const KEY = 'cart.items';

    public function __construct(private Session $session) {}

    /** @return array<int,int> product id => quantity */
    public function raw(): array
    {
        return $this->session->get(self::KEY, []);
    }

    public function count(): int
    {
        return array_sum($this->raw());
    }

    public function add(Product $product, int $quantity): void
    {
        $items = $this->raw();
        $items[$product->id] = ($items[$product->id] ?? 0) + $quantity;
        $this->store($items);
    }

    public function update(int $productId, int $quantity): void
    {
        $items = $this->raw();
        if ($quantity <= 0) {
            unset($items[$productId]);
        } elseif (isset($items[$productId])) {
            $items[$productId] = $quantity;
        }
        $this->store($items);
    }

    public function remove(int $productId): void
    {
        $this->update($productId, 0);
    }

    public function clear(): void
    {
        $this->session->forget(self::KEY);
    }

    /**
     * Cart lines with live product data. Products that were removed or hidden
     * are dropped, and quantities are capped at current stock and the per-item
     * limit. Returns the lines plus notices describing any adjustments.
     *
     * @return array{lines: Collection, notices: array<int,string>}
     */
    public function lines(): array
    {
        $items = $this->raw();
        $notices = [];
        if (! $items) {
            return ['lines' => collect(), 'notices' => []];
        }

        $products = Product::with('category')->whereIn('id', array_keys($items))->get()->keyBy('id');
        $max = (int) config('store.max_quantity_per_item');
        $lines = collect();
        $changed = false;

        foreach ($items as $id => $qty) {
            $product = $products->get($id);
            if (! $product || ! $product->isVisible()) {
                unset($items[$id]);
                $changed = true;
                $notices[] = 'An item in your bag is no longer available and was removed.';
                continue;
            }
            if ($product->stock <= 0) {
                unset($items[$id]);
                $changed = true;
                $notices[] = "{$product->name} is out of stock and was removed from your bag.";
                continue;
            }
            $allowed = min($qty, $product->stock, $max);
            if ($allowed !== $qty) {
                $items[$id] = $allowed;
                $changed = true;
                $notices[] = "Only {$allowed} × {$product->name} can be ordered, so the quantity was updated.";
            }
            $lines->push((object) [
                'product' => $product,
                'quantity' => $allowed,
                'line_total' => round((float) $product->price * $allowed, 2),
            ]);
        }

        if ($changed) {
            $this->store($items);
        }

        return ['lines' => $lines, 'notices' => array_values(array_unique($notices))];
    }

    /** @return array{subtotal: float, shipping: float, total: float} */
    public static function totals(Collection $lines): array
    {
        $subtotal = round($lines->sum('line_total'), 2);
        $shipping = ($subtotal <= 0 || $subtotal >= (float) config('store.free_shipping_minimum'))
            ? 0.0
            : (float) config('store.shipping_fee');

        return ['subtotal' => $subtotal, 'shipping' => $shipping, 'total' => round($subtotal + $shipping, 2)];
    }

    private function store(array $items): void
    {
        $this->session->put(self::KEY, $items);
    }
}
