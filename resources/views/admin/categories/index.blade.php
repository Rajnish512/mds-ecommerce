@extends('admin.sections.layout')
@section('title', 'Categories')
@section('heading', 'Categories')
@section('actions')<a href="{{ route('categories.create') }}" class="btn btn-primary"><i class="fas fa-plus mr-1"></i> New category</a>@endsection

@section('content')
<div class="card">
	<div class="card-header">
		<form method="get" class="form-inline">
			<input type="search" name="q" value="{{ $search }}" class="form-control mr-2" placeholder="Search categories">
			<button class="btn btn-default">Search</button>
			@if($search !== '')<a href="{{ route('categories.index') }}" class="btn btn-link">Clear</a>@endif
		</form>
	</div>
	<div class="card-body p-0 table-responsive">
		<table class="table table-hover mb-0">
			<thead><tr><th style="width:64px"></th><th>Name</th><th>Slug</th><th>Products</th><th>Order</th><th>Status</th><th class="text-right">Actions</th></tr></thead>
			<tbody>
			@forelse($categories as $category)
				<tr>
					<td>@if($category->image)<img src="{{ $category->imageUrl() }}" class="thumb-sm" alt="">@else<span class="thumb-sm">{{ mb_strtoupper(mb_substr($category->name, 0, 2)) }}</span>@endif</td>
					<td><a href="{{ route('categories.edit', $category) }}"><strong>{{ $category->name }}</strong></a></td>
					<td><code>{{ $category->slug }}</code></td>
					<td><a href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->products_count }}</a></td>
					<td>{{ $category->sort_order }}</td>
					<td>@if($category->status)<span class="badge badge-success">Visible</span>@else<span class="badge badge-secondary">Hidden</span>@endif</td>
					<td class="text-right text-nowrap">
						<a href="{{ route('shop.category', $category) }}" target="_blank" rel="noopener" class="btn btn-sm btn-default" title="View in store"><i class="fas fa-eye"></i></a>
						<a href="{{ route('categories.edit', $category) }}" class="btn btn-sm btn-info" title="Edit"><i class="fas fa-pen"></i></a>
						<form action="{{ route('categories.destroy', $category) }}" method="post" class="d-inline" data-confirm="Delete the category “{{ $category->name }}”?">
							@csrf @method('DELETE')
							<button class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
						</form>
					</td>
				</tr>
			@empty
				<tr><td colspan="7" class="text-center text-muted py-5">No categories yet. <a href="{{ route('categories.create') }}">Create the first one</a>.</td></tr>
			@endforelse
			</tbody>
		</table>
	</div>
	@if($categories->hasPages())<div class="card-footer">{{ $categories->links('pagination::bootstrap-4') }}</div>@endif
</div>
@endsection
