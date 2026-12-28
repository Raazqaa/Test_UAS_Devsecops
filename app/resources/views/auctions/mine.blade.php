@extends('layouts.app')

@section('title', 'Barang Lelang Saya')

@section('content')
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:.75rem; margin-bottom:1.25rem;">
    <h1 style="margin:0; font-size:1.6rem; font-weight:800;">Barang Lelang Saya</h1>
    <a href="{{ route('auctions.create') }}" class="btn btn-primary">+ Tambah Barang</a>
</div>

<div class="card" style="overflow-x:auto;">
    @if ($auctions->isEmpty())
        <p style="color:#64748b; text-align:center; padding:1.5rem 0;">Anda belum menambahkan barang lelang.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Harga Saat Ini</th>
                    <th>Bid</th>
                    <th>Batas Lelang</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($auctions as $auction)
                    <tr>
                        <td>
                            <a href="{{ route('auctions.show', $auction) }}" style="color:#047857; font-weight:600; text-decoration:none;">
                                {{ $auction->title }}
                            </a>
                        </td>
                        <td>
                            <span class="badge badge-{{ $auction->status }}">
                                {{ $auction->status === 'open' ? 'Aktif' : ($auction->status === 'sold' ? 'Terjual' : 'Ditutup') }}
                            </span>
                        </td>
                        <td>Rp {{ number_format($auction->current_price, 0, ',', '.') }}</td>
                        <td>{{ $auction->bids_count }}</td>
                        <td>{{ $auction->ends_at->format('d M Y H:i') }}</td>
                        <td style="white-space:nowrap;">
                            @if ($auction->bids_count === 0 && $auction->status === 'open')
                                <a href="{{ route('auctions.edit', $auction) }}" class="btn btn-outline" style="padding:.3rem .65rem; font-size:.82rem;">Edit</a>
                                <form action="{{ route('auctions.destroy', $auction) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding:.3rem .65rem; font-size:.82rem;">Hapus</button>
                                </form>
                            @else
                                <span style="font-size:.8rem; color:#64748b;">Terkunci</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div style="margin-top:1rem;">{{ $auctions->links() }}</div>
    @endif
</div>
@endsection
