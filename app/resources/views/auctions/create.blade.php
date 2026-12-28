@extends('layouts.app')

@section('title', 'Tambah Barang Lelang')

@section('content')
<div class="card" style="max-width:720px; margin:1rem auto;">
    <h1 style="margin-top:0; font-size:1.5rem; font-weight:800;">Tambah Barang Lelang</h1>
    <form action="{{ route('auctions.store') }}" method="POST">
        @csrf
        @include('auctions._form')
        <div style="display:flex; gap:.75rem; margin-top:1rem;">
            <button type="submit" class="btn btn-primary">Publikasikan Lelang</button>
            <a href="{{ route('auctions.mine') }}" class="btn btn-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
