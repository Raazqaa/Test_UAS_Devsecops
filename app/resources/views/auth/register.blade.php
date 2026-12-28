@extends('layouts.app')

@section('title', 'Daftar')

@section('content')
<div class="card max-w-md mx-auto bg-white rounded-xl border border-slate-200 p-6" style="max-width:460px; margin:2rem auto;">
    <h1 style="margin-top:0; font-size:1.5rem; font-weight:700;">Daftar Akun LelangSisa</h1>
    <form action="{{ route('register.store') }}" method="POST">
        @csrf
        <div class="field mb-3">
            <label for="name">Nama Lengkap / Toko</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="100">
        </div>
        <div class="field mb-3">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="150">
        </div>
        <div class="field mb-3">
            <label for="role">Peran Akun</label>
            <select id="role" name="role" required>
                <option value="buyer" @selected(old('role') === 'buyer')>Pembeli (pasang penawaran)</option>
                <option value="seller" @selected(old('role') === 'seller')>Penjual (kelola barang lelang)</option>
            </select>
        </div>
        <div class="field mb-3">
            <label for="password">Kata Sandi (min. 8 karakter)</label>
            <input id="password" type="password" name="password" required minlength="8">
        </div>
        <div class="field mb-4">
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Buat Akun</button>
    </form>
    <p style="margin-bottom:0; margin-top:1rem; text-align:center; font-size:.9rem;">
        Sudah punya akun? <a href="{{ route('login') }}" style="color:#047857; font-weight:600;">Masuk di sini</a>
    </p>
</div>
@endsection
