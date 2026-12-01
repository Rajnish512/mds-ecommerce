{{-- Order summary shared by the thank-you and tracking pages. Expects $order. --}}
<div class="panel" style="margin-top:20px">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px">
        <h3 style="margin:0">Order {{ $order->order_number }}</h3>
        <span class="status {{ $order->status }}">{{ $order->statusLabel() }}</span>
    </div>
    @if($order->status !== 'cancelled')
        @php($reached = array_search($order->status, ['pending', 'confirmed', 'shipped', 'delivered'], true))
        <div class="steps" aria-label="Order progress">
            @foreach(['Placed', 'Confirmed', 'Shipped', 'Delivered'] as $i => $step)
                <div class="{{ $i <= $reached ? 'done' : '' }}">{{ $step }}</div>
            @endforeach
        </div>
    @endif
    @foreach($order->items as $item)
        <div class="sum" style="padding:4px 0"><div><span>{{ $item->product_name }} × {{ $item->quantity }}</span><span>@inr($item->line_total)</span></div></div>
    @endforeach
    <div class="sum" style="margin-top:12px;border-top:1px solid var(--line);padding-top:12px">
        <div><span>Subtotal</span><span>@inr($order->subtotal)</span></div>
        <div><span>Delivery</span><span>{{ (float) $order->shipping > 0 ? \App\Support\Money::inr($order->shipping) : 'Free' }}</span></div>
        <div class="total"><span>{{ $order->status === 'delivered' ? 'Paid on delivery' : 'To pay on delivery' }}</span><span>@inr($order->total)</span></div>
    </div>
</div>
<div class="panel" style="margin-top:16px">
    <h3>Delivering to</h3>
    <dl class="kv">
        <dt>Name</dt><dd>{{ $order->name }}</dd>
        <dt>Phone</dt><dd>{{ $order->phone }}</dd>
        <dt>Address</dt><dd>{{ $order->address_line1 }}@if($order->address_line2), {{ $order->address_line2 }}@endif, {{ $order->city }}, {{ $order->state }} {{ $order->pincode }}</dd>
        <dt>Placed on</dt><dd>{{ $order->created_at->timezone('Asia/Kolkata')->format('j M Y, g:i a') }}</dd>
    </dl>
</div>
