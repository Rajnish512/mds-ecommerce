@extends('store.layout')

@section('content')
<div class="wrap hero">
    <div>
        <span class="eyebrow">New season, new arrivals</span>
        <h1>{{ config('store.tagline') }}</h1>
        <p class="lead">Quality products at fair prices, from electronics and fashion to home essentials. Order online and pay in cash when it arrives.</p>
        <div class="actions">
            <a href="{{ route('shop') }}" class="btn">Shop all products @include('store.partials.icon', ['i' => 'arrow', 's' => 18])</a>
            <a href="{{ route('order.track') }}" class="btn ghost">Track an order</a>
        </div>
    </div>
    <div class="hero-art" aria-hidden="true">
        @foreach($featured->take(2) as $i => $item)
            <a href="{{ route('product.show', $item) }}" class="float f{{ $i + 1 }}" tabindex="-1">
                <div class="img">@include('store.partials.image', ['item' => $item, 'alt' => ''])</div>
                <b>{{ $item->name }}</b>
                <span>@inr($item->price)</span>
            </a>
        @endforeach
    </div>
</div>

<div class="wrap perks">
    <div class="perk"><span class="ico">@include('store.partials.icon', ['i' => 'cash'])</span><div><b>Cash on delivery</b>Pay in cash or UPI when it arrives.</div></div>
    <div class="perk"><span class="ico">@include('store.partials.icon', ['i' => 'truck'])</span><div><b>Free delivery over @inr(config('store.free_shipping_minimum'))</b>Otherwise a flat @inr(config('store.shipping_fee')).</div></div>
    <div class="perk"><span class="ico">@include('store.partials.icon', ['i' => 'pin'])</span><div><b>Track any time</b>With your order number and mobile.</div></div>
</div>

@if($categories->isNotEmpty())
<section class="block">
    <div class="wrap">
        <div class="head"><h2>Shop by category</h2><a href="{{ route('shop') }}">View all</a></div>
        <div class="cats">
            @foreach($categories as $category)
                <a class="cat" href="{{ route('shop.category', $category) }}">
                    <div class="thumb">@include('store.partials.image', ['item' => $category, 'alt' => ''])</div>
                    <b>{{ $category->name }}</b>
                    <span>{{ $category->products_count }} {{ Str::plural('product', $category->products_count) }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($featured->isNotEmpty())
<section class="block">
    <div class="wrap">
        <div class="head"><h2>Featured</h2><a href="{{ route('shop') }}">Shop all</a></div>
        <div class="grid">@foreach($featured as $product)@include('store.partials.card')@endforeach</div>
    </div>
</section>
@endif

<section class="block">
    <div class="wrap">
        <div class="head"><h2>New arrivals</h2><a href="{{ route('shop') }}">Shop all</a></div>
        @if($latest->isEmpty())
            <div class="empty"><h3>Products are coming soon</h3><p class="muted">Check back shortly for our first collection.</p></div>
        @else
            <div class="grid">@foreach($latest as $product)@include('store.partials.card')@endforeach</div>
        @endif
    </div>
</section>
@endsection
