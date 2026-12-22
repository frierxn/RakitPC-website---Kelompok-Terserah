@extends('layouts.app')
@section('title', 'Masuk – RakitPC')

@section('content')
<div class="box au" style="max-width: 400px; margin: 40px auto;">
    <h2>Masuk</h2>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <!-- Email -->
        <label>Email
            <input name="email" type="email" value="{{ old('email') }}" required autofocus>
        </label>

        <!-- Password -->
        <label>Password
            <input name="password" type="password" required>
        </label>

        <!-- Error Message -->
        @if($errors->any())
            <div style="color: red; font-size: 13px; margin-bottom: 10px;">
                {{ $errors->first() }}
            </div>
        @endif

        <button class="btn" style="width:100%">Masuk</button>
    </form>
    <p style="margin-top: 15px; font-size: 14px;">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
    <p class="mu" style="font-size:12px">Demo: user@rakitpc.id / user123 · admin@rakitpc.id / admin123</p>
</div>
@endsection