@extends('admin.sections.layout')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="row">
	<div class="col-lg-3 col-6">
		<div class="small-box bg-info">
			<div class="inner"><h3>{{ $stats['orders'] }}</h3><p>Total orders</p></div>
			<div class="icon"><i class="fas fa-shopping-bag"></i></div>
			<a href="{{ route('orders.index') }}" class="small-box-footer">View orders <i class="fas fa-arrow-circle-right"></i></a>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="small-box bg-warning">
			<div class="inner"><h3>{{ $stats['pending'] }}</h3><p>Pending orders</p></div>
			<div class="icon"><i class="fas fa-clock"></i></div>
			<a href="{{ route('orders.index', ['status' => 'pending']) }}" class="small-box-footer">Review pending <i class="fas fa-arrow-circle-right"></i></a>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="small-box bg-success">
			<div class="inner"><h3>@inr($stats['revenue'])</h3><p>Sales (excl. cancelled)</p></div>
			<div class="icon"><i class="fas fa-rupee-sign"></i></div>
			<a href="{{ route('orders.index') }}" class="small-box-footer">&nbsp;</a>
		</div>
	</div>
	<div class="col-lg-3 col-6">
		<div class="small-box bg-secondary">
			<div class="inner"><h3>{{ $stats['customers'] }}</h3><p>Customers</p></div>
			<div class="icon"><i class="fas fa-users"></i></div>
			<a href="{{ route('customers.index') }}" class="small-box-footer">View customers <i class="fas fa-arrow-circle-right"></i></a>
		</div>
	</div>
</div>

<div class="row">
	<div class="col-lg-8">
		<div class="card">
			<div class="card-header"><h3 class="card-title">Recent orders</h3></div>
			<div class="card-body p-0 table-responsive">
				<table class="table table-hover mb-0">
					<thead><tr><th>Order</th><th>Customer</th><th>Total</th><th>Status</th><th>Placed</th></tr></thead>
					<tbody>
					@forelse($recentOrders as $order)
						<tr>
							<td><a href="{{ route('orders.show', $order) }}">{{ $order->order_number }}</a></td>
							<td>{{ $order->name }}<br><small class="text-muted">{{ $order->phone }}</small></td>
							<td>@inr($order->total)</td>
							<td><span class="badge badge-status-{{ $order->status }}">{{ $order->statusLabel() }}</span></td>
							<td><small>{{ $order->created_at->timezone('Asia/Kolkata')->format('j M, g:i a') }}</small></td>
						</tr>
					@empty
						<tr><td colspan="5" class="text-center text-muted py-4">No orders yet.</td></tr>
					@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
	<div class="col-lg-4">
		<div class="card">
			<div class="card-header"><h3 class="card-title">Low stock ({{ $stats['low_stock'] }})</h3></div>
			<div class="card-body p-0">
				<ul class="list-group list-group-flush">
					@forelse($lowStock as $product)
						<li class="list-group-item d-flex justify-content-between align-items-center">
							<a href="{{ route('products.edit', $product) }}">{{ $product->name }}</a>
							<span class="badge {{ $product->stock === 0 ? 'badge-danger' : 'badge-warning' }}">{{ $product->stock }} left</span>
						</li>
					@empty
						<li class="list-group-item text-muted">All products are well stocked.</li>
					@endforelse
				</ul>
			</div>
			<div class="card-footer"><a href="{{ route('products.index') }}">{{ $stats['products'] }} products in total</a></div>
		</div>
	</div>
</div>
@endsection
