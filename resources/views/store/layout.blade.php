<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') | @endif{{ config('store.name') }}</title>
    <meta name="description" content="@yield('description', config('store.tagline'))">
    <link rel="stylesheet" href="{{ asset('assets/store.css') }}?v=2">
</head>
<body>
<div class="topbar">Free delivery on orders over @inr(config('store.free_shipping_minimum')) · Cash on delivery available across India</div>
<header class="site">
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="logo">MDS<span>Shop</span></a>
        <form class="search" action="{{ route('shop') }}" method="get" role="search">
            <label for="q" class="sr-only">Search products</label>
            <input id="q" name="q" type="search" placeholder="Search products" value="{{ request()->routeIs('shop', 'shop.category') ? request('q') : '' }}">
            <button type="submit">Search</button>
        </form>
        <div class="nav-actions">
            <a href="{{ route('order.track') }}">Track order</a>
            <a href="{{ route('cart.show') }}" class="bag">Bag <b>{{ $cartCount }}</b></a>
        </div>
    </div>
    @if($navCategories->isNotEmpty())
    <nav class="catbar" aria-label="Categories">
        <ul class="wrap">
            <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') ? 'on' : '' }}">All products</a></li>
            @foreach($navCategories as $c)
                <li><a href="{{ route('shop.category', $c) }}" class="{{ request()->is('category/'.$c->slug) ? 'on' : '' }}">{{ $c->name }}</a></li>
            @endforeach
        </ul>
    </nav>
    @endif
</header>

<main>
    <div class="wrap">
        @if(session('success'))<div class="flash ok" role="status">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="flash bad" role="alert">{{ session('error') }}</div>@endif
    </div>
    @yield('content')
</main>

<footer class="site">
    <div class="wrap">
        <div class="foot">
            <div>
                <a href="{{ route('home') }}" class="logo">MDS<span>Shop</span></a>
                <p style="margin-top:10px;max-width:28em">{{ config('store.tagline') }} Pay in cash when your order arrives.</p>
            </div>
            <div>
                <h5>Shop</h5>
                <ul>
                    <li><a href="{{ route('shop') }}">All products</a></li>
                    @foreach($navCategories->take(4) as $c)<li><a href="{{ route('shop.category', $c) }}">{{ $c->name }}</a></li>@endforeach
                </ul>
            </div>
            <div>
                <h5>Help</h5>
                <ul>
                    <li><a href="{{ route('order.track') }}">Track your order</a></li>
                    <li><a href="{{ route('cart.show') }}">Your bag</a></li>
                    @if(config('store.support_phone'))<li>Call {{ config('store.support_phone') }}</li>@endif
                    @if(config('store.support_email'))<li><a href="mailto:{{ config('store.support_email') }}">{{ config('store.support_email') }}</a></li>@endif
                </ul>
            </div>
        </div>
        <div class="copy">
            <span>&copy; {{ date('Y') }} Mishra Digital Solutions. All rights reserved.</span>
            <span>Prices in Indian rupees, inclusive of taxes.</span>
        </div>
    </div>
</footer>
</body>
</html>
