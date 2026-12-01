<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\OrderItem;
use App\Models\Product;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $categoryId = $request->query('category');
        $stock = $request->query('stock');

        $products = Product::with('category')
            ->when($search !== '', fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%")))
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($stock === 'low', fn ($q) => $q->where('stock', '<=', 5))
            ->when($stock === 'out', fn ($q) => $q->where('stock', 0))
            ->latest()->paginate(20)->withQueryString();

        $categories = Category::ordered()->get();

        return view('admin.products.index', compact('products', 'categories', 'search', 'categoryId', 'stock'));
    }

    public function create()
    {
        $categories = Category::ordered()->get();
        if ($categories->isEmpty()) {
            return redirect()->route('categories.create')->with('error', 'Create a category before adding products.');
        }

        return view('admin.products.create', [
            'product' => new Product(['status' => true, 'stock' => 0]),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        if ($request->hasFile('image')) {
            $data['image'] = ImageUpload::store($request->file('image'), 'products');
        }
        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product created.');
    }

    public function show(Product $product)
    {
        return redirect()->route('products.edit', $product);
    }

    public function edit(Product $product)
    {
        $categories = Category::ordered()->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product);
        if ($request->hasFile('image')) {
            ImageUpload::delete($product->image);
            $data['image'] = ImageUpload::store($request->file('image'), 'products');
        } elseif ($request->boolean('remove_image')) {
            ImageUpload::delete($product->image);
            $data['image'] = null;
        }
        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product updated.');
    }

    public function destroy(Product $product)
    {
        if (OrderItem::where('product_id', $product->id)->exists()) {
            $product->update(['status' => false]);

            return back()->with('success', 'This product has orders, so it was hidden from the store instead of deleted.');
        }
        ImageUpload::delete($product->image);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted.');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        $request->merge([
            'slug' => Str::slug($request->input('slug') ?: $request->input('name')),
            'sku' => $request->filled('sku') ? strtoupper(trim($request->input('sku'))) : null,
        ]);

        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:150',
            'slug' => ['required', 'string', 'max:170', Rule::unique('products', 'slug')->ignore($product?->id)],
            'sku' => ['nullable', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($product?->id)],
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:10000',
            'price' => 'required|numeric|min:1|max:9999999',
            'compare_price' => 'nullable|numeric|gt:price|max:9999999',
            'stock' => 'required|integer|min:0|max:1000000',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|in:0,1',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'compare_price.gt' => 'The MRP must be higher than the selling price, or left empty.',
        ]);
        unset($data['image']);
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
