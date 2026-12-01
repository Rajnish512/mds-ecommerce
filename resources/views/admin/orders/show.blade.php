@extends('admin.sections.layout')
@section('title', 'Order '.$order->order_number)
@section('heading')
	Order {{ $order->order_number }} <span class="badge badge-status-{{ $order->status }}" style="font-size:.9rem;vertical-align:middle">{{ $order->statusLabel() }}</span>
@endsection
@section('actions')<a href="{{ route('orders.index') }}" class="btn btn-default">Back to orders</a>@endsection

@section('content')
<div class="row">
	<div class="col-lg-8">
		<div class="card">
			<div class="card-header"><h3 class="card-title">Items</h3></div>
			<div class="card-body p-0 table-responsive">
				<table class="table mb-0">
					<thead><tr><th>Product</th><th>Price</th><th>Qty</th><th class="text-right">Total</th></tr></thead>
					<tbody>
					@foreach($order->items as $item)
						<tr>
							<td>
								@if($item->product)<a href="{{ route('products.edit', $item->product) }}">{{ $item->product_name }}</a>@else{{ $item->product_name }} <small class="text-muted">(deleted)</small>@endif
								@if($item->sku)<br><small class="text-muted">SKU {{ $item->sku }}</small>@endif
							</td>
							<td>@inr($item->price)</td>
							<td>{{ $item->quantity }}</td>
							<td class="text-right">@inr($item->line_total)</td>
						</tr>
					@endforeach
					</tbody>
					<tfoot>
						<tr><td colspan="3" class="text-right">Subtotal</td><td class="text-right">@inr($order->subtotal)</td></tr>
						<tr><td colspan="3" class="text-right">Delivery</td><td class="text-right">{{ (float) $order->shipping > 0 ? \App\Support\Money::inr($order->shipping) : 'Free' }}</td></tr>
						<tr><th colspan="3" class="text-right">To collect (cash on delivery)</th><th class="text-right">@inr($order->total)</th></tr>
					</tfoot>
				</table>
			</div>
		</div>
		<div class="card">
			<div class="card-header"><h3 class="card-title">Delivery address</h3></div>
			<div class="card-body">
				<strong>{{ $order->name }}</strong><br>
				{{ $order->address_line1 }}<br>
				@if($order->address_line2){{ $order->address_line2 }}<br>@endif
				{{ $order->city }}, {{ $order->state }} {{ $order->pincode }}<br>
				<i class="fas fa-phone mr-1 mt-2"></i> <a href="tel:+91{{ $order->phone }}">{{ $order->phone }}</a>
				@if($order->email)<br><i class="fas fa-envelope mr-1"></i> <a href="mailto:{{ $order->email }}">{{ $order->email }}</a>@endif
				@if($order->notes)<hr><strong>Customer note:</strong> {{ $order->notes }}@endif
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card">
			<div class="card-header"><h3 class="card-title">Update order</h3></div>
			<div class="card-body">
				<form action="{{ route('orders.update', $order) }}" method="post" data-confirm="Save the new status for this order?">
					@csrf @method('PUT')
					<div class="form-group">
						<label for="status">Status</label>
						<select name="status" id="status" class="form-control" @disabled($order->status === 'cancelled')>
							@foreach(\App\Models\Order::STATUSES as $key => $label)
								<option value="{{ $key }}" @selected($order->status === $key)>{{ $label }}</option>
							@endforeach
						</select>
						@if($order->status === 'cancelled')
							<small class="form-text text-muted">Cancelled orders can't be reopened.</small>
						@else
							<small class="form-text text-muted">Cancelling puts the items back into stock.</small>
						@endif
					</div>
					<div class="form-group">
						<label for="admin_notes">Internal notes</label>
						<textarea name="admin_notes" id="admin_notes" rows="4" class="form-control" maxlength="2000" placeholder="Only visible to admins">{{ old('admin_notes', $order->admin_notes) }}</textarea>
					</div>
					@if($order->status === 'cancelled')<input type="hidden" name="status" value="cancelled">@endif
					<button class="btn btn-primary btn-block">Save</button>
				</form>
			</div>
		</div>
		<div class="card">
			<div class="card-body">
				<dl class="mb-0">
					<dt>Placed</dt><dd>{{ $order->created_at->timezone('Asia/Kolkata')->format('j M Y, g:i a') }}</dd>
					<dt>Last updated</dt><dd>{{ $order->updated_at->timezone('Asia/Kolkata')->format('j M Y, g:i a') }}</dd>
					<dt>Payment</dt><dd class="mb-0">Cash on delivery</dd>
				</dl>
			</div>
		</div>
	</div>
</div>
@endsection
