@extends('layouts.auth')

@section('title', 'Register')

@section('content')

<h2 class="auth-title">Buat Akun Baru</h2>

@if($errors->any())
    <div class="flash flash-error">
        <ul class="error-list">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('register.submit') }}" class="stack">
    @csrf

    <label class="field">
        <span class="label">Nama</span>
        <input type="text" name="name" class="input" value="{{ old('name') }}" required>
    </label>

    <label class="field">
        <span class="label">Email</span>
        <input type="email" name="email" class="input" value="{{ old('email') }}" required>
    </label>

    <label class="field">
        <span class="label">Password</span>
        <input type="password" name="password" class="input" required>
    </label>

    <label class="field">
        <span class="label">Konfirmasi Password</span>
        <input type="password" name="password_confirmation" class="input" required>
    </label>

    <button class="button button-primary" type="submit">Daftar</button>
</form>

<p class="auth-switch">
    Sudah punya akun?
    <a href="{{ route('login') }}">Login di sini</a>
</p>

@endsection
