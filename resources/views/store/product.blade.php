@extends('store.layout')

@section('title', $product->name)
@section('description', $product->short_description ?: $product->name)

@section('content')
<div class="wrap page-head">
    <nav class="crumbs" aria-label="Breadcrumb">
        <a href="{{ route('home') }}">Home</a><span>/</span>
        <a href="{{ route('shop.category', $product->category) }}">{{ $product->category->name }}</a><span>/</span>
        <span>{{ $product->name }}</span>
    </nav>
</div>

<div class="wrap pdp">
    <div class="gallery">@include('store.partials.image', ['item' => $product, 'alt' => $product->name])</div>

    <div>
        <a href="{{ route('shop.category', $product->category) }}" class="eyebrow">{{ $product->category->name }}</a>
        <h1>{{ $product->name }}</h1>
        <div class="price">
            <b>@inr($product->price)</b>
            @if($product->discountPercent())
                <s>MRP @inr($product->compare_price)</s>
                <span class="off">{{ $product->discountPercent() }}% off</span>
            @endif
        </div>
        <p class="tax">Inclusive of all taxes</p>

        @if($product->short_description)<p class="summary-text">{{ $product->short_description }}</p>@endif

        @if(! $product->inStock())
            <p class="stock out">Out of stock</p>
        @elseif($product->stock <= 5)
            <p class="stock low">Only {{ $product->stock }} left. Order soon.</p>
        @else
            <p class="stock in">In stock</p>
        @endif

        @if($product->inStock())
        <form action="{{ route('cart.add', $product) }}" method="post" class="buy" data-add-to-bag>
            @csrf
            <label for="quantity" class="sr-only">Quantity</label>
            <select id="quantity" name="quantity" class="input">
                @for($i = 1; $i <= min($product->stock, config('store.max_quantity_per_item')); $i++)
                    <option value="{{ $i }}">Qty {{ $i }}</option>
                @endfor
            </select>
            <button type="submit" class="btn">@include('store.partials.icon', ['i' => 'bag', 's' => 18]) Add to bag</button>
            <button type="submit" name="buy_now" value="1" class="btn accent buy-now">Buy now</button>
        </form>
        @endif

        <div class="facts">
            <span>@include('store.partials.icon', ['i' => 'cash', 's' => 18]) Cash on delivery available</span>
            <span>@include('store.partials.icon', ['i' => 'truck', 's' => 18]) Free delivery on orders over @inr(config('store.free_shipping_minimum'))</span>
            @if($product->sku)<span class="muted" style="font-size:.85rem">SKU: {{ $product->sku }}</span>@endif
        </div>
    </div>
</div>

@if($product->description)
<section class="block" style="padding-top:0">
    <div class="wrap">
        <h2 style="margin-bottom:14px">Product details</h2>
        <div class="desc">{{ $product->description }}</div>
    </div>
</section>
@endif

@if($related->isNotEmpty())
<section class="block">
    <div class="wrap">
        <div class="head"><h2>You may also like</h2><a href="{{ route('shop.category', $product->category) }}">More in {{ $product->category->name }}</a></div>
        <div class="grid">@foreach($related as $product)@include('store.partials.card')@endforeach</div>
    </div>
</section>
@endif
@endsection
