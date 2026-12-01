<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<meta name="robots" content="noindex">
		<title>@yield('title', 'Admin') | {{ config('store.name') }} Admin</title>
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
		<link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">
		<link rel="stylesheet" href="{{ asset('admin-assets/css/adminlte.min.css') }}">
		<link rel="stylesheet" href="{{ asset('admin-assets/css/custom.css') }}">
		<style>
			.thumb-sm { width: 48px; height: 48px; object-fit: cover; border-radius: 6px; background: #eef1f5; display: inline-grid; place-items: center; font-weight: 700; color: #6c757d; font-size: .8rem; }
			.table td, .table th { vertical-align: middle; }
			.badge-status-pending { background: #ffc107; color: #1f2d3d; }
			.badge-status-confirmed { background: #17a2b8; color: #fff; }
			.badge-status-shipped { background: #007bff; color: #fff; }
			.badge-status-delivered { background: #28a745; color: #fff; }
			.badge-status-cancelled { background: #6c757d; color: #fff; }
		</style>
	</head>
	<body class="hold-transition sidebar-mini">
		<div class="wrapper">
			<nav class="main-header navbar navbar-expand navbar-white navbar-light">
				<ul class="navbar-nav">
					<li class="nav-item">
						<a class="nav-link" data-widget="pushmenu" href="#" role="button" aria-label="Toggle menu"><i class="fas fa-bars"></i></a>
					</li>
					<li class="nav-item d-none d-sm-inline-block">
						<a href="{{ route('home') }}" class="nav-link" target="_blank" rel="noopener">View store <i class="fas fa-external-link-alt ml-1" style="font-size:.75rem"></i></a>
					</li>
				</ul>
				<ul class="navbar-nav ml-auto">
					<li class="nav-item dropdown">
						<a class="nav-link" data-toggle="dropdown" href="#">
							<i class="fas fa-user-circle mr-1"></i> {{ auth('admin')->user()->name }}
						</a>
						<div class="dropdown-menu dropdown-menu-right p-3">
							<strong>{{ auth('admin')->user()->name }}</strong>
							<div class="text-muted mb-2">{{ auth('admin')->user()->email }}</div>
							<div class="dropdown-divider"></div>
							<form action="{{ route('admin.logout') }}" method="post">
								@csrf
								<button type="submit" class="dropdown-item text-danger px-0"><i class="fas fa-sign-out-alt mr-2"></i> Log out</button>
							</form>
						</div>
					</li>
				</ul>
			</nav>
			@include('admin.sections.sidebar')
			<div class="content-wrapper">
				<section class="content-header">
					<div class="container-fluid my-2">
						<div class="row mb-2 align-items-center">
							<div class="col-sm-6"><h1>@yield('heading')</h1></div>
							<div class="col-sm-6 text-sm-right">@yield('actions')</div>
						</div>
					</div>
				</section>
				<section class="content">
					<div class="container-fluid">
						@include('admin.message')
						@yield('content')
					</div>
				</section>
			</div>
			<footer class="main-footer">
				<strong>&copy; {{ date('Y') }} Mishra Digital Solutions.</strong>
			</footer>
		</div>
		<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js') }}"></script>
		<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
		<script src="{{ asset('admin-assets/js/adminlte.min.js') }}"></script>
		<script>
			// Confirm before destructive actions.
			document.addEventListener('submit', function (e) {
				var msg = e.target.getAttribute('data-confirm');
				if (msg && !window.confirm(msg)) { e.preventDefault(); }
			});
			// Auto-fill slug from name until the slug is edited by hand.
			(function () {
				var name = document.getElementById('name'), slug = document.getElementById('slug');
				if (!name || !slug) return;
				var touched = slug.value !== '';
				slug.addEventListener('input', function () { touched = true; });
				name.addEventListener('input', function () {
					if (touched) return;
					slug.value = name.value.toLowerCase().trim().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
				});
			})();
		</script>
		@yield('script')
	</body>
</html>
