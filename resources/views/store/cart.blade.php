@extends('store.layout')

@section('title', 'Your bag')

@section('content')
<div class="wrap page-head"><h1 style="font-size:2rem;margin:0">Your bag</h1></div>

<div class="wrap">
    @foreach($notices as $notice)<div class="flash warn">{{ $notice }}</div>@endforeach
</div>

@if($lines->isEmpty())
    <div class="wrap" style="padding:20px 0 60px">
        <div class="empty">
            <h3>Your bag is empty</h3>
            <p class="muted">Find something you love and add it here.</p>
            <a href="{{ route('shop') }}" class="btn">Start shopping</a>
        </div>
    </div>
@else
<div class="wrap two">
    <div class="panel">
        @foreach($lines as $line)
            <div class="line">
                <a href="{{ route('product.show', $line->product) }}" class="thumb">@include('store.partials.image', ['item' => $line->product, 'alt' => $line->product->name])</a>
                <div>
                    <h4><a href="{{ route('product.show', $line->product) }}">{{ $line->product->name }}</a></h4>
                    <span class="muted" style="font-size:.88rem">@inr($line->product->price) each</span>
                    <div class="controls">
                        <form action="{{ route('cart.update', $line->product->id) }}" method="post">
                            @csrf @method('PATCH')
                            <label for="qty-{{ $line->product->id }}" class="sr-only">Quantity</label>
                            <select id="qty-{{ $line->product->id }}" name="quantity" class="input" onchange="this.form.submit()">
                                @for($i = 1; $i <= min($line->product->stock, config('store.max_quantity_per_item')); $i++)
                                    <option value="{{ $i }}" @selected($i === $line->quantity)>Qty {{ $i }}</option>
                                @endfor
                            </select>
                            <noscript><button class="btn small ghost">Update</button></noscript>
                        </form>
                        <form action="{{ route('cart.remove', $line->product->id) }}" method="post">
                            @csrf @method('DELETE')
                            <button class="link-btn" type="submit">Remove</button>
                        </form>
                    </div>
                </div>
                <div class="amt">@inr($line->line_total)</div>
            </div>
        @endforeach
    </div>

    <aside class="panel">
        <h3>Order summary</h3>
        <div class="sum">
            <div><span>Subtotal</span><span>@inr($totals['subtotal'])</span></div>
            <div><span>Delivery</span><span>{{ $totals['shipping'] > 0 ? \App\Support\Money::inr($totals['shipping']) : 'Free' }}</span></div>
            <div class="total"><span>Total</span><span>@inr($totals['total'])</span></div>
        </div>
        @if($totals['shipping'] > 0)
            <p class="note">Add @inr(config('store.free_shipping_minimum') - $totals['subtotal']) more for free delivery.</p>
        @endif
        <a href="{{ route('checkout.show') }}" class="btn block" style="margin-top:16px">Checkout</a>
        <a href="{{ route('shop') }}" class="btn ghost block" style="margin-top:10px">Continue shopping</a>
    </aside>
</div>
@endif
@endsection
