@extends('store.layout')

@section('title', 'Checkout')

@section('content')
<div class="wrap page-head">
    <div class="crumbs"><a href="{{ route('cart.show') }}">Bag</a> / Checkout</div>
    <h1 style="font-size:2rem;margin:0">Checkout</h1>
</div>

<div class="wrap">
    @foreach($notices as $notice)<div class="flash warn">{{ $notice }}</div>@endforeach
    @if($errors->any())<div class="flash bad" role="alert">Please fix the highlighted fields below.</div>@endif
</div>

<form class="wrap two" action="{{ route('checkout.store') }}" method="post" novalidate>
    @csrf
    <div class="panel">
        <h3>Delivery details</h3>
        <div class="row2">
            <div class="field">
                <label for="name">Full name</label>
                <input class="input" id="name" name="name" value="{{ old('name') }}" autocomplete="name" required maxlength="100">
                @error('name')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="phone">Mobile number</label>
                <input class="input" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" inputmode="tel" placeholder="10-digit mobile" required>
                @error('phone')<p class="err">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="field">
            <label for="email">Email <span class="muted">(optional)</span></label>
            <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email">
            @error('email')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="address_line1">Address</label>
            <input class="input" id="address_line1" name="address_line1" value="{{ old('address_line1') }}" autocomplete="address-line1" placeholder="House no., building, street" required>
            @error('address_line1')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="address_line2">Area / landmark <span class="muted">(optional)</span></label>
            <input class="input" id="address_line2" name="address_line2" value="{{ old('address_line2') }}" autocomplete="address-line2">
        </div>
        <div class="row2">
            <div class="field">
                <label for="city">City</label>
                <input class="input" id="city" name="city" value="{{ old('city') }}" autocomplete="address-level2" required>
                @error('city')<p class="err">{{ $message }}</p>@enderror
            </div>
            <div class="field">
                <label for="pincode">PIN code</label>
                <input class="input" id="pincode" name="pincode" value="{{ old('pincode') }}" autocomplete="postal-code" inputmode="numeric" maxlength="6" required>
                @error('pincode')<p class="err">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="field">
            <label for="state">State</label>
            <select class="input" id="state" name="state" autocomplete="address-level1" required>
                <option value="">Select state</option>
                @foreach($states as $state)<option @selected(old('state') === $state)>{{ $state }}</option>@endforeach
            </select>
            @error('state')<p class="err">{{ $message }}</p>@enderror
        </div>
        <div class="field">
            <label for="notes">Delivery instructions <span class="muted">(optional)</span></label>
            <textarea class="input" id="notes" name="notes" rows="2" maxlength="500">{{ old('notes') }}</textarea>
        </div>

        <h3 style="margin-top:8px">Payment</h3>
        <div class="cod">
            <input type="radio" checked disabled aria-label="Cash on delivery" style="margin-top:4px">
            <div><b>Cash on delivery</b><span class="muted" style="font-size:.9rem">Pay in cash or UPI to the delivery partner when your order arrives.</span></div>
        </div>
    </div>

    <aside class="panel">
        <h3>Your order</h3>
        @foreach($lines as $line)
            <div class="mini"><span>{{ $line->product->name }} × {{ $line->quantity }}</span><span>@inr($line->line_total)</span></div>
        @endforeach
        <div class="sum" style="margin-top:12px;border-top:1px solid var(--line);padding-top:12px">
            <div><span>Subtotal</span><span>@inr($totals['subtotal'])</span></div>
            <div><span>Delivery</span><span>{{ $totals['shipping'] > 0 ? \App\Support\Money::inr($totals['shipping']) : 'Free' }}</span></div>
            <div class="total"><span>To pay on delivery</span><span>@inr($totals['total'])</span></div>
        </div>
        <button type="submit" class="btn block" style="margin-top:16px">Place order</button>
        <p class="note">By placing your order you agree to pay @inr($totals['total']) on delivery.</p>
    </aside>
</form>
@endsection
