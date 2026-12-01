<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function admin(int $role = 2): User
    {
        $user = User::create(['name' => 'Admin', 'email' => 'admin'.$role.'@example.com', 'password' => 'secret-pass']);
        $user->forceFill(['role' => $role])->save();

        return $user;
    }

    public function test_guests_are_sent_to_login_for_every_admin_page(): void
    {
        foreach (['/admin/dashboard', '/admin/categories', '/admin/categories/create', '/admin/products', '/admin/orders', '/admin/customers'] as $url) {
            $this->get($url)->assertRedirect(route('admin.login'));
        }
        $this->post('/admin/categories', ['name' => 'X', 'status' => 1])->assertRedirect(route('admin.login'));
        $this->assertSame(0, Category::count());
    }

    public function test_non_admin_user_cannot_get_in(): void
    {
        $this->admin(1);
        $this->post('/admin/authenticate', ['email' => 'admin1@example.com', 'password' => 'secret-pass'])
            ->assertSessionHas('error');
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));

        // Even if signed in some other way, the role is re-checked on every request.
        $this->actingAs(User::first(), 'admin')->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_log_in_and_out(): void
    {
        $this->admin();
        $this->post('/admin/authenticate', ['email' => 'admin2@example.com', 'password' => 'wrong'])->assertSessionHas('error');
        $this->post('/admin/authenticate', ['email' => 'admin2@example.com', 'password' => 'secret-pass'])->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/dashboard')->assertOk()->assertSee('Dashboard');
        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->get('/admin/dashboard')->assertRedirect(route('admin.login'));
    }

    public function test_admin_manages_categories_and_products(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin, 'admin');

        $this->post('/admin/categories', ['name' => 'Home Decor', 'status' => 1])->assertRedirect(route('categories.index'));
        $category = Category::firstWhere('slug', 'home-decor');
        $this->assertNotNull($category);

        $this->post('/admin/products', [
            'category_id' => $category->id, 'name' => 'Brass Lamp', 'price' => 1499, 'compare_price' => 1999,
            'stock' => 7, 'status' => 1, 'is_featured' => 1,
            'image' => UploadedFile::fake()->image('lamp.jpg', 600, 600),
        ])->assertRedirect(route('products.index'));

        $product = Product::firstWhere('slug', 'brass-lamp');
        $this->assertTrue($product->is_featured);
        $this->assertNotNull($product->image);
        $this->assertFileExists(public_path($product->image));

        $this->get('/admin/products')->assertOk()->assertSee('Brass Lamp');
        $this->get(route('products.edit', $product))->assertOk();

        $this->put(route('products.update', $product), [
            'category_id' => $category->id, 'name' => 'Brass Lamp', 'slug' => 'brass-lamp', 'price' => 1299,
            'stock' => 3, 'status' => 1, 'remove_image' => 1,
        ])->assertRedirect(route('products.index'));
        $path = $product->image;
        $product->refresh();
        $this->assertEquals(1299, (float) $product->price);
        $this->assertNull($product->image);
        $this->assertFileDoesNotExist(public_path($path));
        $this->assertFalse($product->is_featured);

        // MRP must be above the price.
        $this->put(route('products.update', $product), [
            'category_id' => $category->id, 'name' => 'Brass Lamp', 'price' => 1299, 'compare_price' => 1000, 'stock' => 3, 'status' => 1,
        ])->assertSessionHasErrors('compare_price');

        // A category with products can't be deleted.
        $this->delete(route('categories.destroy', $category))->assertSessionHas('error');
        $this->delete(route('products.destroy', $product))->assertRedirect(route('products.index'));
        $this->delete(route('categories.destroy', $category))->assertRedirect(route('categories.index'));
        $this->assertSame(0, Category::count());
    }

    public function test_cancelling_an_order_restocks_and_cannot_be_reopened(): void
    {
        $category = Category::create(['name' => 'Gadgets', 'slug' => 'gadgets', 'status' => 1]);
        $product = Product::create(['category_id' => $category->id, 'name' => 'Speaker', 'slug' => 'speaker', 'price' => 500, 'stock' => 4, 'status' => true]);
        $this->post(route('cart.add', $product), ['quantity' => 3]);
        $this->post('/checkout', [
            'name' => 'Ravi', 'phone' => '9123456789', 'address_line1' => '1 Main St',
            'city' => 'Jaipur', 'state' => 'Rajasthan', 'pincode' => '302001',
        ]);
        $order = Order::first();
        $this->assertSame(1, $product->fresh()->stock);

        $this->actingAs($this->admin(), 'admin');
        $this->get('/admin/orders')->assertOk()->assertSee($order->order_number);
        $this->get(route('orders.show', $order))->assertOk()->assertSee('Speaker');
        $this->get('/admin/customers')->assertOk()->assertSee('9123456789');
        $this->get('/admin/dashboard')->assertOk()->assertSee($order->order_number);

        $this->put(route('orders.update', $order), ['status' => 'shipped'])->assertSessionHas('success');
        $this->assertSame(1, $product->fresh()->stock);

        $this->put(route('orders.update', $order), ['status' => 'cancelled'])->assertSessionHas('success');
        $this->assertSame(4, $product->fresh()->stock);

        $this->put(route('orders.update', $order), ['status' => 'pending'])->assertSessionHas('error');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(4, $product->fresh()->stock);
    }

    public function test_products_with_orders_are_hidden_not_deleted(): void
    {
        $category = Category::create(['name' => 'Gadgets', 'slug' => 'gadgets', 'status' => 1]);
        $product = Product::create(['category_id' => $category->id, 'name' => 'Speaker', 'slug' => 'speaker', 'price' => 500, 'stock' => 4, 'status' => true]);
        $this->post(route('cart.add', $product));
        $this->post('/checkout', ['name' => 'Ravi', 'phone' => '9123456789', 'address_line1' => '1 Main St', 'city' => 'Jaipur', 'state' => 'Rajasthan', 'pincode' => '302001']);

        $this->actingAs($this->admin(), 'admin');
        $this->delete(route('products.destroy', $product))->assertSessionHas('success');
        $this->assertFalse($product->fresh()->status);
    }
}
