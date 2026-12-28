@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="card max-w-md mx-auto bg-white rounded-xl border border-slate-200 p-6" style="max-width:440px; margin:2rem auto;">
    <h1 style="margin-top:0; font-size:1.5rem; font-weight:700;">Masuk ke LelangSisa</h1>
    <form action="{{ route('login.store') }}" method="POST">
        @csrf
        <div class="field mb-3">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="field mb-3">
            <label for="password">Kata Sandi</label>
            <input id="password" type="password" name="password" required>
        </div>
        <div class="field mb-4" style="display:flex; align-items:center; gap:.5rem;">
            <input id="remember" type="checkbox" name="remember" style="width:auto;">
            <label for="remember" style="margin:0; font-weight:400;">Ingat saya</label>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>
    </form>
    <p style="margin-bottom:0; margin-top:1rem; text-align:center; font-size:.9rem;">
        Belum punya akun? <a href="{{ route('register') }}" style="color:#047857; font-weight:600;">Daftar sekarang</a>
    </p>
</div>
@endsection
