@extends('store.layout')

@section('title', 'Order placed')

@section('content')
<div class="wrap">
    <div class="center">
        <div class="tick" aria-hidden="true">✓</div>
        <h1 style="font-size:2rem">Thank you, {{ $order->name }}!</h1>
        <p class="lead" style="margin-bottom:6px">Your order <b>{{ $order->order_number }}</b> has been placed. We'll call {{ $order->phone }} to confirm it.</p>
        <p class="muted">Keep your order number. You can track it any time with your mobile number.</p>

        @include('store.partials.order')

        <div style="display:flex;gap:10px;margin-top:22px;flex-wrap:wrap">
            <a href="{{ route('shop') }}" class="btn">Continue shopping</a>
            <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="btn ghost">Track this order</a>
        </div>
    </div>
</div>
@endsection
