@extends('store.layout')

@section('content')
<div class="wrap hero">
    <div>
        <span class="eyebrow">New season, new arrivals</span>
        <h1>{{ config('store.tagline') }}</h1>
        <p class="lead">Quality products at fair prices, from electronics and fashion to home essentials. Order online and pay in cash when it arrives.</p>
        <a href="{{ route('shop') }}" class="btn">Shop all products</a>
        <a href="{{ route('order.track') }}" class="btn ghost" style="margin-left:8px">Track an order</a>
    </div>
    <div class="hero-art" aria-hidden="true"></div>
</div>

<div class="wrap perks">
    <div class="perk"><b>Cash on delivery</b>Pay when your order reaches you.</div>
    <div class="perk"><b>Free delivery over @inr(config('store.free_shipping_minimum'))</b>Otherwise a flat @inr(config('store.shipping_fee')).</div>
    <div class="perk"><b>Track any time</b>Use your order number and phone.</div>
</div>

@if($categories->isNotEmpty())
<section class="block">
    <div class="wrap">
        <div class="head"><h2>Shop by category</h2><a href="{{ route('shop') }}">View all</a></div>
        <div class="cats">
            @foreach($categories as $category)
                <a class="cat" href="{{ route('shop.category', $category) }}">
                    <div class="thumb">@include('store.partials.image', ['item' => $category, 'alt' => $category->name])</div>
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
