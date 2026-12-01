<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Support\Money;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    private function product(array $attrs = [], array $catAttrs = []): Product
    {
        $category = Category::create(array_merge(['name' => 'Gadgets', 'slug' => 'gadgets-'.uniqid(), 'status' => 1], $catAttrs));

        return Product::create(array_merge([
            'category_id' => $category->id, 'name' => 'Test Earbuds', 'slug' => 'test-earbuds-'.uniqid(),
            'price' => 600, 'stock' => 5, 'status' => true,
        ], $attrs));
    }

    private function address(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Asha Verma', 'phone' => '98765 43210', 'email' => 'asha@example.com',
            'address_line1' => '12 MG Road', 'city' => 'Pune', 'state' => 'Maharashtra', 'pincode' => '411001',
        ], $overrides);
    }

    public function test_storefront_pages_render(): void
    {
        $p = $this->product(['is_featured' => true]);

        $this->get('/')->assertOk()->assertSee('Test Earbuds');
        $this->get('/shop')->assertOk()->assertSee('Test Earbuds');
        $this->get('/shop?q=earbuds')->assertOk()->assertSee('Test Earbuds');
        $this->get('/shop?q=nothingmatches')->assertOk()->assertSee('No products found');
        $this->get(route('shop.category', $p->category))->assertOk()->assertSee('Test Earbuds');
        $this->get(route('product.show', $p))->assertOk()->assertSee('₹600');
        $this->get('/cart')->assertOk()->assertSee('Your bag is empty');
        $this->get('/track-order')->assertOk();
    }

    public function test_hidden_products_and_categories_are_not_shown(): void
    {
        $hiddenProduct = $this->product(['name' => 'Secret Item', 'status' => false]);
        $inHiddenCategory = $this->product(['name' => 'Category Hidden Item'], ['status' => 0]);

        $this->get('/shop')->assertDontSee('Secret Item')->assertDontSee('Category Hidden Item');
        $this->get(route('product.show', $hiddenProduct))->assertNotFound();
        $this->get(route('product.show', $inHiddenCategory))->assertNotFound();
        $this->get(route('shop.category', $inHiddenCategory->category))->assertNotFound();
        $this->post(route('cart.add', $hiddenProduct))->assertNotFound();
    }

    public function test_full_cod_checkout_reduces_stock_and_shows_confirmation(): void
    {
        $p = $this->product(['price' => 600, 'stock' => 5]);

        $this->post(route('cart.add', $p), ['quantity' => 2])->assertRedirect();
        $this->get('/cart')->assertSee('₹1,200')->assertSee('Free');
        $this->get('/checkout')->assertOk()->assertSee('Cash on delivery');

        $response = $this->post('/checkout', $this->address());
        $order = Order::first();
        $response->assertRedirect(route('order.thanks', $order->order_number));

        $this->assertSame('9876543210', $order->phone);
        $this->assertSame('pending', $order->status);
        $this->assertEquals(1200, (float) $order->total);
        $this->assertEquals(0, (float) $order->shipping);
        $this->assertSame(3, $p->fresh()->stock);
        $this->assertCount(1, $order->items);

        $this->get(route('order.thanks', $order->order_number))->assertOk()->assertSee($order->order_number);
        $this->get('/cart')->assertSee('Your bag is empty');
    }

    public function test_shipping_fee_applies_below_free_delivery_minimum(): void
    {
        $p = $this->product(['price' => 300]);
        $this->post(route('cart.add', $p));
        $this->post('/checkout', $this->address());

        $order = Order::first();
        $this->assertEquals(49, (float) $order->shipping);
        $this->assertEquals(349, (float) $order->total);
    }

    public function test_cannot_order_more_than_stock(): void
    {
        $p = $this->product(['stock' => 2]);
        $this->post(route('cart.add', $p), ['quantity' => 2]);

        // Stock drops after the item was added (someone else bought it).
        $p->update(['stock' => 1]);

        $this->post('/checkout', $this->address())->assertRedirect(route('cart.show'));
        $this->assertSame(0, Order::count());
        $this->get('/cart')->assertSee('Only 1');
    }

    public function test_out_of_stock_cannot_be_added(): void
    {
        $p = $this->product(['stock' => 0]);
        $this->post(route('cart.add', $p))->assertSessionHas('error');
        $this->assertSame([], session('cart.items', []));
    }

    public function test_checkout_validates_indian_phone_and_pincode(): void
    {
        $p = $this->product();
        $this->post(route('cart.add', $p));

        $this->post('/checkout', $this->address(['phone' => '12345', 'pincode' => '0123']))
            ->assertSessionHasErrors(['phone', 'pincode']);
        $this->assertSame(0, Order::count());
    }

    public function test_thank_you_page_is_private_and_tracking_needs_matching_phone(): void
    {
        $p = $this->product();
        $this->post(route('cart.add', $p));
        $this->post('/checkout', $this->address());
        $order = Order::first();

        // A different browser can't see the confirmation page.
        $this->flushSession();
        $this->get(route('order.thanks', $order->order_number))->assertRedirect(route('order.track'));

        $this->post('/track-order', ['order_number' => $order->order_number, 'phone' => '9999999999'])
            ->assertOk()->assertSee("couldn't find", false);
        $this->post('/track-order', ['order_number' => strtolower($order->order_number), 'phone' => '+91 98765 43210'])
            ->assertOk()->assertSee('12 MG Road');
    }

    public function test_add_to_bag_answers_json_for_in_page_requests(): void
    {
        $p = $this->product(['stock' => 2]);

        $this->postJson(route('cart.add', $p), ['quantity' => 2])
            ->assertOk()->assertJson(['count' => 2]);
        $this->postJson(route('cart.add', $p))
            ->assertStatus(422)->assertJsonPath('count', 2);
        $this->postJson(route('cart.add', $this->product(['stock' => 0])))
            ->assertStatus(422);
    }

    public function test_money_uses_indian_grouping(): void
    {
        $this->assertSame('₹499', Money::inr(499));
        $this->assertSame('₹1,25,000', Money::inr(125000));
        $this->assertSame('₹12,34,567.50', Money::inr(1234567.5));
    }
}
