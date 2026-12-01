@extends('store.layout')

@section('title', 'Order placed')

@section('content')
<div class="wrap">
    <div class="center">
        <div class="tick" aria-hidden="true">@include('store.partials.icon', ['i' => 'check', 's' => 32])</div>
        <h1 style="font-size:clamp(1.6rem,4vw,2.1rem)">Thank you, {{ $order->name }}!</h1>
        <p class="lead" style="margin-bottom:6px">Your order <b>{{ $order->order_number }}</b> has been placed. We'll call {{ $order->phone }} to confirm it.</p>
        <p class="muted">Keep your order number. You can track it any time with your mobile number.</p>

        @include('store.partials.order')

        <div class="actions" style="margin-top:22px">
            <a href="{{ route('shop') }}" class="btn">Continue shopping</a>
            <a href="{{ route('order.track', ['order_number' => $order->order_number]) }}" class="btn ghost">Track this order</a>
        </div>
    </div>
</div>
@endsection
