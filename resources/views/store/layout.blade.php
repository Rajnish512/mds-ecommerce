<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#174a6d">
    <title>@hasSection('title')@yield('title') | @endif{{ config('store.name') }}</title>
    <meta name="description" content="@yield('description', config('store.tagline'))">
    <link rel="stylesheet" href="{{ asset('assets/store.css') }}?v=5">
</head>
<body>
<a href="#main" class="skip">Skip to content</a>
<div class="topbar">Free delivery over @inr(config('store.free_shipping_minimum')) · Cash on delivery across India</div>
<header class="site">
    <div class="wrap nav">
        <a href="{{ route('home') }}" class="logo" aria-label="{{ config('store.name') }} home">MDS<span>Shop</span></a>
        <form class="search" action="{{ route('shop') }}" method="get" role="search">
            <label for="q" class="sr-only">Search products</label>
            @include('store.partials.icon', ['i' => 'search', 's' => 18])
            <input id="q" name="q" type="search" placeholder="Search for products" value="{{ request()->routeIs('shop', 'shop.category') ? request('q') : '' }}" enterkeyhint="search">
            <button type="submit">Search</button>
        </form>
        <div class="nav-actions">
            <a href="{{ route('order.track') }}" class="icon-link" title="Track order">@include('store.partials.icon', ['i' => 'truck'])<span class="label">Track order</span></a>
            <a href="{{ route('cart.show') }}" class="icon-link" title="Your bag">
                @include('store.partials.icon', ['i' => 'bag'])<span class="label">Bag</span>
                <span class="bag-count" data-bag-count aria-label="{{ $cartCount }} items in bag">{{ $cartCount }}</span>
            </a>
        </div>
    </div>
</header>
@if($navCategories->isNotEmpty())
<nav class="catbar" aria-label="Categories">
    <ul class="wrap">
        <li><a href="{{ route('shop') }}" class="{{ request()->routeIs('shop') && ! request('q') ? 'on' : '' }}">All products</a></li>
        @foreach($navCategories as $c)
            <li><a href="{{ route('shop.category', $c) }}" class="{{ request()->is('category/'.$c->slug) ? 'on' : '' }}">{{ $c->name }}</a></li>
        @endforeach
    </ul>
</nav>
@endif

<main id="main">
    <div class="wrap">
        @if(session('success'))<div class="flash ok" role="status">@include('store.partials.icon', ['i' => 'check', 's' => 18]) {{ session('success') }}</div>@endif
        @if(session('error'))<div class="flash bad" role="alert">{{ session('error') }}</div>@endif
    </div>
    @yield('content')
</main>

<footer class="site">
    <div class="wrap">
        <div class="foot">
            <div>
                <a href="{{ route('home') }}" class="logo">MDS<span>Shop</span></a>
                <p style="margin-top:10px;max-width:28em">{{ config('store.tagline') }} Pay in cash or UPI when your order arrives.</p>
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
                    @if(config('store.support_phone'))<li><a href="tel:{{ preg_replace('/\s+/', '', config('store.support_phone')) }}">Call {{ config('store.support_phone') }}</a></li>@endif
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

<div class="toast" role="status" aria-live="polite" data-toast></div>
<script>
// Add to bag without leaving the page (falls back to a normal form post without JS).
(function () {
    var toast = document.querySelector('[data-toast]'), timer;
    function show(html, bad) {
        toast.innerHTML = html; toast.classList.toggle('bad', !!bad); toast.classList.add('show');
        clearTimeout(timer); timer = setTimeout(function () { toast.classList.remove('show'); }, 3500);
    }
    function esc(s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; }
    document.addEventListener('submit', function (e) {
        var form = e.target;
        if (!form.matches('[data-add-to-bag]')) return;
        var submitter = e.submitter;
        if (submitter && submitter.name === 'buy_now') return; // go straight to checkout
        e.preventDefault();
        var btn = submitter || form.querySelector('button[type=submit]');
        btn && btn.classList.add('loading');
        fetch(form.action, {
            method: 'POST', body: new FormData(form), credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (r) { return r.json().then(function (d) { return { ok: r.ok, d: d }; }); })
          .then(function (res) {
              var msg = res.d.message || (res.ok ? 'Added to your bag.' : 'Something went wrong. Please try again.');
              if (res.ok) {
                  document.querySelectorAll('[data-bag-count]').forEach(function (el) {
                      el.textContent = res.d.count; el.setAttribute('aria-label', res.d.count + ' items in bag');
                      el.classList.add('bump'); setTimeout(function () { el.classList.remove('bump'); }, 250);
                  });
                  show('<span>' + esc(msg) + '</span><a href="{{ route('cart.show') }}">View bag</a>');
              } else {
                  show('<span>' + esc(msg) + '</span>', true);
              }
          })
          .catch(function () { show('<span>Could not reach the store. Check your connection and try again.</span>', true); })
          .finally(function () { btn && btn.classList.remove('loading'); });
    });
})();
</script>
</body>
</html>
