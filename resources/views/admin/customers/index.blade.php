@extends('admin.sections.layout')
@section('title', 'Customers')
@section('heading', 'Customers')

@section('content')
<div class="card">
	<div class="card-header">
		<form method="get" class="form-inline">
			<input type="search" name="q" value="{{ $search }}" class="form-control mr-2" placeholder="Name or phone">
			<button class="btn btn-default">Search</button>
			@if($search !== '')<a href="{{ route('customers.index') }}" class="btn btn-link">Clear</a>@endif
		</form>
		<small class="text-muted d-block mt-2">Customers check out as guests, so they're grouped by mobile number.</small>
	</div>
	<div class="card-body p-0 table-responsive">
		<table class="table table-hover mb-0">
			<thead><tr><th>Name</th><th>Phone</th><th>Email</th><th>City</th><th>Orders</th><th>Total spent</th><th>Last order</th></tr></thead>
			<tbody>
			@forelse($customers as $c)
				<tr>
					<td>{{ $c->name }}</td>
					<td><a href="{{ route('orders.index', ['q' => $c->phone]) }}">{{ $c->phone }}</a></td>
					<td>{{ $c->email ?: '—' }}</td>
					<td>{{ $c->city }}</td>
					<td>{{ $c->orders_count }}</td>
					<td>@inr($c->total_spent)</td>
					<td><small>{{ \Illuminate\Support\Carbon::parse($c->last_order_at)->timezone('Asia/Kolkata')->format('j M Y') }}</small></td>
				</tr>
			@empty
				<tr><td colspan="7" class="text-center text-muted py-5">No customers yet. They appear here after their first order.</td></tr>
			@endforelse
			</tbody>
		</table>
	</div>
	@if($customers->hasPages())<div class="card-footer">{{ $customers->links('pagination::bootstrap-4') }}</div>@endif
</div>
@endsection
