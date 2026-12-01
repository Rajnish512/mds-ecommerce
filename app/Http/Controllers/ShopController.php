<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function home()
    {
        $categories = Category::active()->ordered()->withCount(['products' => fn ($q) => $q->where('status', true)])->get();

        $featured = Product::visible()->with('category')->where('is_featured', true)->latest()->take(8)->get();
        $latest = Product::visible()->with('category')->latest()->take(8)->get();

        return view('store.home', compact('categories', 'featured', 'latest'));
    }

    public function index(Request $request, ?Category $category = null)
    {
        if ($category && (int) $category->status !== 1) {
            abort(404);
        }

        $search = trim((string) $request->query('q', ''));
        $sort = $request->query('sort', 'newest');

        $products = Product::visible()->with('category')
            ->when($category, fn ($q) => $q->where('category_id', $category->id))
            ->when($search !== '', function ($q) use ($search) {
                $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $search) . '%';
                $q->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('short_description', 'like', $like));
            })
            ->when($request->boolean('in_stock'), fn ($q) => $q->where('stock', '>', 0));

        match ($sort) {
            'price_low' => $products->orderBy('price'),
            'price_high' => $products->orderByDesc('price'),
            'name' => $products->orderBy('name'),
            default => $products->latest(),
        };

        $products = $products->paginate(12)->withQueryString();
        $categories = Category::active()->ordered()->get();

        return view('store.shop', compact('products', 'categories', 'category', 'search', 'sort'));
    }

    public function product(Product $product)
    {
        $product->load('category');
        if (! $product->isVisible()) {
            abort(404);
        }

        $related = Product::visible()->with('category')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->inRandomOrder()->take(4)->get();

        return view('store.product', compact('product', 'related'));
    }
}
