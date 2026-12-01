@extends('admin.sections.layout')
@section('title', 'Products')
@section('heading', 'Products')
@section('actions')<a href="{{ route('products.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> New product</a>@endsection

@section('content')
<div class="card">
	<div class="card-header">
		<form method="get" class="form-inline">
			<input type="search" name="q" value="{{ $search }}" class="form-control mr-2 mb-1" placeholder="Search name or SKU">
			<select name="category" class="form-control mr-2 mb-1">
				<option value="">All categories</option>
				@foreach($categories as $c)<option value="{{ $c->id }}" @selected((string) $categoryId === (string) $c->id)>{{ $c->name }}</option>@endforeach
			</select>
			<select name="stock" class="form-control mr-2 mb-1">
				<option value="">Any stock</option>
				<option value="low" @selected($stock === 'low')>Low (5 or fewer)</option>
				<option value="out" @selected($stock === 'out')>Out of stock</option>
			</select>
			<button class="btn btn-default mb-1">Filter</button>
			@if($search !== '' || $categoryId || $stock)<a href="{{ route('products.index') }}" class="btn btn-link mb-1">Clear</a>@endif
		</form>
	</div>
	<div class="card-body p-0 table-responsive">
		<table class="table table-hover mb-0">
			<thead><tr><th style="width:64px"></th><th>Product</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
			<tbody>
			@forelse($products as $product)
				<tr>
					<td>@if($product->image)<img src="{{ $product->imageUrl() }}" class="thumb-sm" alt="">@else<span class="thumb-sm">{{ mb_strtoupper(mb_substr($product->name, 0, 2)) }}</span>@endif</td>
					<td>
						<a href="{{ route('products.edit', $product) }}"><strong>{{ $product->name }}</strong></a>
						@if($product->is_featured)<span class="badge badge-warning ml-1">Featured</span>@endif
						@if($product->sku)<br><small class="text-muted">SKU {{ $product->sku }}</small>@endif
					</td>
					<td>{{ $product->category->name }}</td>
					<td>@inr($product->price)@if($product->compare_price)<br><small class="text-muted"><s>@inr($product->compare_price)</s></small>@endif</td>
					<td>
						@if($product->stock === 0)<span class="badge badge-danger">Out</span>
						@elseif($product->stock <= 5)<span class="badge badge-warning">{{ $product->stock }}</span>
						@else {{ $product->stock }} @endif
					</td>
					<td>@if($product->status)<span class="badge badge-success">Visible</span>@else<span class="badge badge-secondary">Hidden</span>@endif</td>
					<td class="text-right text-nowrap">
						@if($product->status)<a href="{{ route('product.show', $product) }}" target="_blank" rel="noopener" class="btn btn-sm btn-default" title="View in store"><i class="fas fa-eye"></i></a>@endif
						<a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-info" title="Edit"><i class="fas fa-pen"></i></a>
						<form action="{{ route('products.destroy', $product) }}" method="post" class="d-inline" data-confirm="Delete “{{ $product->name }}”? Products with orders are hidden instead.">
							@csrf @method('DELETE')
							<button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
						</form>
					</td>
				</tr>
			@empty
				<tr><td colspan="7" class="text-center text-muted py-5">No products found. <a href="{{ route('products.create') }}">Add a product</a>.</td></tr>
			@endforelse
			</tbody>
		</table>
	</div>
	@if($products->hasPages())<div class="card-footer">{{ $products->links('pagination::bootstrap-4') }}</div>@endif
</div>
@endsection
