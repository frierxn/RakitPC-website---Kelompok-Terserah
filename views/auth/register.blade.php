@extends('layouts.app')
@section('title', 'Daftar – RakitPC')

@section('content')
<div class="box au" style="max-width: 400px; margin: 40px auto;">
    <h2>Daftar Akun</h2>
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <!-- Nama -->
        <label>Nama
            <input name="name" type="text" value="{{ old('name') }}" required autofocus>
        </label>

        <!-- Email -->
        <label>Email
            <input name="email" type="email" value="{{ old('email') }}" required>
        </label>

        <!-- Password -->
        <label>Password (min. 6 karakter)
            <input name="password" type="password" required>
        </label>

        <!-- Konfirmasi Password -->
        <label>Konfirmasi Password
            <input name="password_confirmation" type="password" required>
        </label>

        @if($errors->any())
            <div style="color: red; font-size: 13px; margin-bottom: 10px;">
                {{ $errors->first() }}
            </div>
        @endif

        <button class="btn" style="width:100%">Daftar</button>
    </form>
    <p style="margin-top: 15px; font-size: 14px;">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
</div>
@endsection