@extends('store.layout')

@section('title', 'Your bag')

@section('content')
<div class="wrap page-head"><h1>Your bag @if($lines->isNotEmpty())<span class="muted" style="font-size:1rem;font-weight:500">({{ $lines->sum('quantity') }} {{ Str::plural('item', $lines->sum('quantity')) }})</span>@endif</h1></div>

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
                <a href="{{ route('product.show', $line->product) }}" class="thumb" tabindex="-1" aria-hidden="true">@include('store.partials.image', ['item' => $line->product, 'alt' => ''])</a>
                <div>
                    <h4><a href="{{ route('product.show', $line->product) }}">{{ $line->product->name }}</a></h4>
                    <span class="each">@inr($line->product->price) each</span>
                    <div class="controls">
                        <form action="{{ route('cart.update', $line->product->id) }}" method="post">
                            @csrf @method('PATCH')
                            <label for="qty-{{ $line->product->id }}" class="sr-only">Quantity for {{ $line->product->name }}</label>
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
        @php($min = (float) config('store.free_shipping_minimum'))
        @if($totals['shipping'] > 0)
            <p class="note">Add <b>@inr($min - $totals['subtotal'])</b> more for free delivery.</p>
            <div class="progress" aria-hidden="true"><i style="width: {{ min(100, round($totals['subtotal'] / $min * 100)) }}%"></i></div>
        @else
            <p class="note" style="color:var(--ok)">You've unlocked free delivery.</p>
        @endif
        <a href="{{ route('checkout.show') }}" class="btn block" style="margin-top:16px">Checkout</a>
        <a href="{{ route('shop') }}" class="btn ghost block" style="margin-top:10px">Continue shopping</a>
    </aside>
</div>
@endif
@endsection
