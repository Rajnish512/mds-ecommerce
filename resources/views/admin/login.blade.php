<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="robots" content="noindex">
		<title>Admin sign in | {{ config('store.name') }}</title>
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
		<link rel="stylesheet" href="{{ asset('admin-assets/plugins/fontawesome-free/css/all.min.css') }}">
		<link rel="stylesheet" href="{{ asset('admin-assets/css/adminlte.min.css') }}">
		<link rel="stylesheet" href="{{ asset('admin-assets/css/custom.css') }}">
	</head>
	<body class="hold-transition login-page">
		<div class="login-box">
			@include('admin.message')
			<div class="card card-outline card-primary">
				<div class="card-header text-center">
					<a href="{{ route('home') }}" class="h3"><b>MDS</b>Shop Admin</a>
				</div>
				<div class="card-body">
					<p class="login-box-msg">Sign in to manage your store</p>
					<form action="{{ route('admin.authenticate') }}" method="post">
						@csrf
						<div class="input-group mb-3">
							<input type="email" name="email" id="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="Email" autocomplete="username" required autofocus>
							<div class="input-group-append"><div class="input-group-text"><span class="fas fa-envelope"></span></div></div>
							@error('email')<p class="invalid-feedback">{{ $message }}</p>@enderror
						</div>
						<div class="input-group mb-3">
							<input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" placeholder="Password" autocomplete="current-password" required>
							<div class="input-group-append"><div class="input-group-text"><span class="fas fa-lock"></span></div></div>
							@error('password')<p class="invalid-feedback">{{ $message }}</p>@enderror
						</div>
						<div class="row align-items-center">
							<div class="col-7">
								<div class="icheck-primary">
									<input type="checkbox" id="remember" name="remember" value="1">
									<label for="remember">Remember me</label>
								</div>
							</div>
							<div class="col-5">
								<button type="submit" class="btn btn-primary btn-block">Sign in</button>
							</div>
						</div>
					</form>
					<p class="mb-0 mt-3"><a href="{{ route('home') }}">&larr; Back to the store</a></p>
				</div>
			</div>
		</div>
		<script src="{{ asset('admin-assets/plugins/jquery/jquery.min.js') }}"></script>
		<script src="{{ asset('admin-assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
		<script src="{{ asset('admin-assets/js/adminlte.min.js') }}"></script>
	</body>
</html>
