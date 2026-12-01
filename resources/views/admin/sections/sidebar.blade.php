@php($pending = \App\Models\Order::where('status', 'pending')->count())
<aside class="main-sidebar sidebar-dark-primary elevation-4">
	<a href="{{ route('admin.dashboard') }}" class="brand-link">
		<span class="brand-image img-circle elevation-3 d-inline-grid bg-primary text-white" style="width:33px;height:33px;display:inline-grid;place-items:center;font-weight:800;font-size:.85rem;opacity:.9">M</span>
		<span class="brand-text font-weight-light">MDS Shop</span>
	</a>
	<div class="sidebar">
		<nav class="mt-2">
			<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
				<li class="nav-item">
					<a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
						<i class="nav-icon fas fa-tachometer-alt"></i><p>Dashboard</p>
					</a>
				</li>
				<li class="nav-item">
					<a href="{{ route('orders.index') }}" class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
						<i class="nav-icon fas fa-shopping-bag"></i>
						<p>Orders @if($pending)<span class="badge badge-warning right">{{ $pending }}</span>@endif</p>
					</a>
				</li>
				<li class="nav-item">
					<a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
						<i class="nav-icon fas fa-tag"></i><p>Products</p>
					</a>
				</li>
				<li class="nav-item">
					<a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
						<i class="nav-icon fas fa-folder"></i><p>Categories</p>
					</a>
				</li>
				<li class="nav-item">
					<a href="{{ route('customers.index') }}" class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}">
						<i class="nav-icon fas fa-users"></i><p>Customers</p>
					</a>
				</li>
			</ul>
		</nav>
	</div>
</aside>
