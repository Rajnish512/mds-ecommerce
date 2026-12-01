@extends('store.layout')

@section('title', 'Track your order')

@section('content')
<div class="wrap">
    <div class="center">
        <h1 style="font-size:clamp(1.6rem,4vw,2.1rem)">Track your order</h1>
        <p class="muted" style="margin-bottom:18px">Enter the order number from your confirmation and the mobile number you ordered with.</p>

        <form method="post" action="{{ route('order.track.lookup') }}" class="panel">
            @csrf
            <div class="row2">
                <div class="field">
                    <label for="order_number">Order number</label>
                    <input class="input" id="order_number" name="order_number" value="{{ old('order_number', request('order_number')) }}" placeholder="e.g. MDS261201ABCDE" required>
                </div>
                <div class="field">
                    <label for="phone">Mobile number</label>
                    <input class="input" id="phone" name="phone" value="{{ request('phone') }}" inputmode="tel" required>
                </div>
            </div>
            <button class="btn" type="submit">Track order</button>
        </form>

        @if($searched && ! $order)
            <div class="flash bad">We couldn't find an order with those details. Check the order number and mobile number and try again.</div>
        @endif

        @if($order)
            @include('store.partials.order')
        @endif
    </div>
</div>
@endsection
