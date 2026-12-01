@extends('admin.sections.layout')
@section('title', 'Orders')
@section('heading', 'Orders')

@section('content')
<ul class="nav nav-pills mb-3">
	<li class="nav-item"><a class="nav-link {{ $status ? '' : 'active' }}" href="{{ route('orders.index', array_filter(['q' => $search ?: null])) }}">All <span class="badge badge-light">{{ $counts->sum() }}</span></a></li>
	@foreach(\App\Models\Order::STATUSES as $key => $label)
		<li class="nav-item"><a class="nav-link {{ $status === $key ? 'active' : '' }}" href="{{ route('orders.index', array_filter(['status' => $key, 'q' => $search ?: null])) }}">{{ $label }} <span class="badge badge-light">{{ $counts[$key] ?? 0 }}</span></a></li>
	@endforeach
</ul>
<div class="card">
	<div class="card-header">
		<form method="get" class="form-inline">
			@if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
			<input type="search" name="q" value="{{ $search }}" class="form-control mr-2" placeholder="Order no., name or phone">
			<button class="btn btn-default">Search</button>
			@if($search !== '')<a href="{{ route('orders.index', array_filter(['status' => $status])) }}" class="btn btn-link">Clear</a>@endif
		</form>
	</div>
	<div class="card-body p-0 table-responsive">
		<table class="table table-hover mb-0">
			<thead><tr><th>Order</th><th>Customer</th><th>City</th><th>Items</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
			<tbody>
			@forelse($orders as $order)
				<tr>
					<td><a href="{{ route('orders.show', $order) }}"><strong>{{ $order->order_number }}</strong></a></td>
					<td>{{ $order->name }}<br><small class="text-muted">{{ $order->phone }}</small></td>
					<td>{{ $order->city }}<br><small class="text-muted">{{ $order->pincode }}</small></td>
					<td>{{ $order->items_count }}</td>
					<td>@inr($order->total)</td>
					<td><span class="badge badge-status-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
					<td><small>{{ $order->created_at->timezone('Asia/Kolkata')->format('j M Y, g:i a') }}</small></td>
				</tr>
			@empty
				<tr><td colspan="7" class="text-center text-muted py-5">No orders found.</td></tr>
			@endforelse
			</tbody>
		</table>
	</div>
	@if($orders->hasPages())<div class="card-footer">{{ $orders->links('pagination::bootstrap-4') }}</div>@endif
</div>
@endsection
