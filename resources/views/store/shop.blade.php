@extends('store.layout')

@section('title', $category ? $category->name : ($search !== '' ? 'Search: '.$search : 'All products'))
@section('description', $category?->description ?: config('store.tagline'))

@section('content')
<div class="wrap page-head">
    <nav class="crumbs" aria-label="Breadcrumb"><a href="{{ route('home') }}">Home</a><span>/</span><span>{{ $category ? $category->name : 'Shop' }}</span></nav>
    <h1>@if($search !== '')Results for “{{ $search }}”@else{{ $category ? $category->name : 'All products' }}@endif</h1>
    @if($category?->description)<p class="muted" style="margin-top:6px">{{ $category->description }}</p>@endif
</div>

<div class="wrap shop">
    <aside class="side" aria-label="Categories">
        <h4>Categories</h4>
        <ul>
            <li><a href="{{ route('shop', array_filter(['q' => $search ?: null])) }}" class="{{ $category ? '' : 'on' }}">All products</a></li>
            @foreach($categories as $c)
                <li><a href="{{ route('shop.category', [$c] + array_filter(['q' => $search ?: null])) }}" class="{{ $category?->id === $c->id ? 'on' : '' }}">{{ $c->name }}</a></li>
            @endforeach
        </ul>
    </aside>

    <div>
        <form class="toolbar" method="get">
            @if($search !== '')<input type="hidden" name="q" value="{{ $search }}">@endif
            <span class="muted">{{ $products->total() }} {{ Str::plural('product', $products->total()) }}</span>
            <div class="controls">
                <label class="check"><input type="checkbox" name="in_stock" value="1" @checked(request()->boolean('in_stock')) onchange="this.form.submit()"> In stock only</label>
                <label for="sort" class="sr-only">Sort by</label>
                <select id="sort" name="sort" class="input" onchange="this.form.submit()">
                    <option value="newest" @selected($sort === 'newest')>Newest</option>
                    <option value="price_low" @selected($sort === 'price_low')>Price: low to high</option>
                    <option value="price_high" @selected($sort === 'price_high')>Price: high to low</option>
                    <option value="name" @selected($sort === 'name')>Name A–Z</option>
                </select>
                <noscript><button class="btn small">Apply</button></noscript>
            </div>
        </form>

        @if($products->isEmpty())
            <div class="empty">
                <h3>No products found</h3>
                <p class="muted">Try a different search or browse all products.</p>
                <a href="{{ route('shop') }}" class="btn">Browse all products</a>
            </div>
        @else
            <div class="grid cols-3">
                @foreach($products as $product)@include('store.partials.card')@endforeach
            </div>
            {{ $products->links() }}
        @endif
    </div>
</div>
@endsection
