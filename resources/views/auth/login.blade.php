@extends('layouts.auth')

@section('title', 'Login')

@section('content')

<h2 class="auth-title">Katalog Produk</h2>
<p class="auth-subtitle">Masuk untuk mengelola katalog dan komentar.</p>

@if(session('success'))
	<div class="flash flash-success">{{ session('success') }}</div>
@endif

@if($errors->any())
	<div class="flash flash-error">
		<ul class="error-list">
			@foreach($errors->all() as $error)
				<li>{{ $error }}</li>
			@endforeach
		</ul>
	</div>
@endif

<form method="POST" action="{{ route('login.submit') }}" class="stack">
	@csrf

	<label class="field">
		<span class="label">Email</span>
		<input type="email" name="email" class="input" value="{{ old('email') }}" required>
	</label>

	<label class="field">
		<span class="label">Password</span>
		<input type="password" name="password" class="input" required>
	</label>

	<button class="button button-primary" type="submit">Login</button>
</form>

<p class="auth-switch">
	Belum punya akun?
	<a href="{{ route('register') }}">Daftar sekarang</a>
</p>

@endsection