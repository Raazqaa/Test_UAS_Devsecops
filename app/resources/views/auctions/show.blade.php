@extends('layouts.app')

@section('title', $auction->title)

@section('content')
<a href="{{ route('auctions.index') }}" style="color:#047857; text-decoration:none; font-size:.9rem; font-weight:600;">&larr; Kembali ke Katalog</a>

<div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); gap:1.25rem; margin-top:1rem;">
    <section class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.75rem;">
            <span class="badge badge-{{ $auction->status }}">
                {{ $auction->status === 'open' ? 'Lelang Aktif' : ($auction->status === 'sold' ? 'Terjual' : 'Ditutup') }}
            </span>
            <span style="font-size:.85rem; color:#64748b;">{{ $auction->category }}</span>
        </div>
        <h1 style="margin:0 0 .5rem; font-size:1.6rem; font-weight:800;">{{ $auction->title }}</h1>
        <p style="color:#475569; margin-top:0;">{{ $auction->description }}</p>

        <table>
            <tr><th>Penjual</th><td>{{ $auction->seller->name }}</td></tr>
            <tr><th>Jumlah</th><td>{{ $auction->quantity }}</td></tr>
            <tr><th>Harga Awal</th><td>Rp {{ number_format($auction->starting_price, 0, ',', '.') }}</td></tr>
            <tr><th>Kenaikan Min.</th><td>Rp {{ number_format($auction->min_increment, 0, ',', '.') }}</td></tr>
            <tr><th>Layak Konsumsi s.d.</th><td>{{ $auction->expires_at->format('d M Y H:i') }} WIB</td></tr>
            <tr><th>Lelang Berakhir</th><td>{{ $auction->ends_at->format('d M Y H:i') }} WIB</td></tr>
            @if ($auction->winner)
                <tr><th>Pemenang</th><td><strong>{{ $auction->winner->name }}</strong></td></tr>
            @endif
        </table>
    </section>

    <section class="card">
        <div style="font-size:.85rem; color:#64748b;">Harga Tertinggi Saat Ini</div>
        <div style="font-size:2rem; font-weight:800; color:#047857; margin-bottom:1rem;">
            Rp {{ number_format($auction->current_price, 0, ',', '.') }}
        </div>

        @if ($auction->isOpen())
            @auth
                @if (auth()->user()->isBuyer())
                    <form action="{{ route('bids.store', $auction) }}" method="POST" style="margin-bottom:1.5rem;">
                        @csrf
                        <div class="field">
                            <label for="amount">Nominal Penawaran Anda (min. Rp {{ number_format($minimumNextBid, 0, ',', '.') }})</label>
                            <input id="amount" type="number" name="amount" min="{{ $minimumNextBid }}" step="500" value="{{ old('amount', $minimumNextBid) }}" required>
                        </div>
                        <button type="submit" class="btn btn-primary" style="width:100%;">Pasang Bid Sekarang</button>
                    </form>
                @else
                    <div class="alert" style="background:#fef3c7; color:#92400e;">
                        Akun penjual tidak dapat memasang penawaran. Masuk sebagai pembeli untuk ikut lelang.
                    </div>
                @endif
            @else
                <div class="alert" style="background:#e2e8f0; color:#334155;">
                    <a href="{{ route('login') }}" style="color:#047857; font-weight:700;">Masuk</a> sebagai pembeli untuk memasang penawaran.
                </div>
            @endauth
        @else
            <div class="alert" style="background:#e2e8f0; color:#334155;">
                Lelang ini sudah ditutup.
            </div>
        @endif

        <h2 style="font-size:1.05rem; margin:1rem 0 .5rem;">Riwayat Penawaran ({{ $auction->bids->count() }})</h2>
        @if ($auction->bids->isEmpty())
            <p style="color:#64748b; font-size:.9rem;">Belum ada penawaran.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Pembeli</th>
                        <th>Nominal</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($auction->bids as $bid)
                        <tr>
                            <td>{{ $bid->buyer->name }}</td>
                            <td><strong>Rp {{ number_format($bid->amount, 0, ',', '.') }}</strong></td>
                            <td style="font-size:.8rem; color:#64748b;">{{ $bid->created_at->format('d M H:i:s') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </section>
</div>
@endsection
