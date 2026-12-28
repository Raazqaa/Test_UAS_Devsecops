@extends('layouts.app')

@section('title', 'Katalog Lelang')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:1rem; margin-bottom:1.25rem;">
    <div>
        <h1 style="margin:0; font-size:1.75rem; font-weight:800;">Lelang Makanan Sisa Layak Jual</h1>
        <p style="margin:.25rem 0 0; color:#475569;">Hemat biaya, kurangi limbah makanan dengan penawaran langsung yang transparan.</p>
    </div>
</div>

<form action="{{ route('auctions.index') }}" method="GET" class="card" style="margin-bottom:1.25rem; display:flex; gap:.75rem; flex-wrap:wrap; align-items:flex-end;">
    <div style="flex:2; min-width:200px;">
        <label for="q">Cari Barang</label>
        <input id="q" type="text" name="q" value="{{ $search }}" placeholder="Contoh: croissant, bento, sayur...">
    </div>
    <div style="flex:1; min-width:160px;">
        <label for="category">Kategori</label>
        <select id="category" name="category">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
            @endforeach
        </select>
    </div>
    <div style="flex:1; min-width:140px;">
        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="open" @selected($statusFilter === 'open')>Sedang Dibuka</option>
            <option value="sold" @selected($statusFilter === 'sold')>Terjual</option>
            <option value="closed" @selected($statusFilter === 'closed')>Ditutup</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Filter</button>
</form>

@if ($auctions->isEmpty())
    <div class="card" style="text-align:center; color:#64748b; padding:2.5rem;">
        Belum ada barang lelang yang sesuai dengan filter Anda.
    </div>
@else
    <div class="grid">
        @foreach ($auctions as $auction)
            <article class="card" style="display:flex; flex-direction:column; gap:.6rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; gap:.5rem;">
                    <span class="badge badge-{{ $auction->status }}">
                        {{ $auction->status === 'open' ? 'Aktif' : ($auction->status === 'sold' ? 'Terjual' : 'Ditutup') }}
                    </span>
                    <span style="font-size:.8rem; color:#64748b;">{{ $auction->category }}</span>
                </div>
                <h2 style="margin:0; font-size:1.1rem; font-weight:700;">
                    <a href="{{ route('auctions.show', $auction) }}" style="color:inherit; text-decoration:none;">
                        {{ $auction->title }}
                    </a>
                </h2>
                <p style="margin:0; font-size:.88rem; color:#475569;">
                    {{ \Illuminate\Support\Str::limit($auction->description, 95) }}
                </p>
                <div style="font-size:.85rem; color:#334155;">
                    Jumlah: <strong>{{ $auction->quantity }}</strong> &bull; {{ $auction->bids_count }} bid
                </div>
                <div style="margin-top:auto; padding-top:.5rem; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
                    <div>
                        <div style="font-size:.75rem; color:#64748b;">Harga Saat Ini</div>
                        <div style="font-size:1.15rem; font-weight:800; color:#047857;">
                            Rp {{ number_format($auction->current_price, 0, ',', '.') }}
                        </div>
                    </div>
                    <a href="{{ route('auctions.show', $auction) }}" class="btn btn-primary">Lihat</a>
                </div>
                <div style="font-size:.78rem; color:#64748b;">
                    Berakhir: {{ $auction->ends_at->format('d M Y H:i') }} WIB
                </div>
            </article>
        @endforeach
    </div>

    <div style="margin-top:1.5rem;">
        {{ $auctions->links() }}
    </div>
@endif
@endsection
