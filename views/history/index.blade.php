@extends('layouts.app')
@section('title', 'Riwayat – RakitPC')

@section('content')
<h2>Riwayat Transaksi</h2>

@forelse($orders as $order)
<div class="box" style="margin-bottom:12px">
    <div class="row sp">
        <b>{{ $order->kode }}</b>
        <span class="st {{ $order->status === 'Lunas' ? 'ok' : 'wr' }}">{{ $order->status }}</span>
    </div>
    <div class="mu" style="font-size:13px">{{ tgl_id($order->tgl) }} · {{ $order->metode }} · {{ $order->alamat }}</div>

    @foreach($order->items as $item)
    <div class="rv">
        <div class="row sp">
            <span>{{ $item->nama }} ×{{ $item->qty }}</span>
            <span>{{ rp($item->harga * $item->qty) }}</span>
        </div>
        
        @if($order->status === 'Lunas' && $item->product)
            {{-- Cari ulasan khusus untuk pesanan (invoice) ini --}}
            @php 
                $r = $reviews->where('product_id', $item->product_id)
                             ->where('order_id', $order->id)
                             ->first(); 
            @endphp
            
            @if($r)
                <div><span class="star">{{ stars($r->rating) }}</span> {{ $r->teks }}</div>
                <div class="row">
                    <button class="btn o s" onclick="document.getElementById('rev-{{ $item->product_id }}-{{ $order->id }}').showModal()">Edit ulasan</button>
                    <form method="POST" action="{{ route('review.destroy', $r) }}">
                        @csrf @method('DELETE')
                        <button class="btn d s">Hapus</button>
                    </form>
                </div>
            @else
                <button class="btn o s" onclick="document.getElementById('rev-{{ $item->product_id }}-{{ $order->id }}').showModal()">Beri rating & ulasan</button>
            @endif

            <dialog id="rev-{{ $item->product_id }}-{{ $order->id }}" style="border-radius:12px; padding:20px; border:1px solid var(--br);">
                <form method="POST" action="{{ route('review.store', ['order' => $order->id, 'product' => $item->product_id]) }}">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    
                    <h3 style="margin-top:0">Ulasan: {{ $item->nama }}</h3>
                    <label>Rating
                        <select name="rating" style="margin-bottom:10px">
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" @selected(($r->rating ?? 5) == $i)>{{ stars($i) }} ({{ $i }})</option>
                            @endfor
                        </select>
                    </label>
                    <label>Ulasan <textarea name="teks" required>{{ $r->teks ?? '' }}</textarea></label>
                    <div class="row" style="margin-top:10px">
                        <button class="btn" type="submit">Simpan</button>
                        <button class="btn o" type="button" onclick="this.closest('dialog').close()">Batal</button>
                    </div>
                </form>
            </dialog>
        @endif
    </div>
    @endforeach

    <div class="row sp" style="margin-top:8px">
        <b>Total {{ rp($order->total) }}</b>
        @if($order->status !== 'Lunas')
            <form method="POST" action="{{ route('history.pay', $order) }}">
                @csrf
                <button class="btn s">Bayar Sekarang</button>
            </form>
        @endif
    </div>
</div>
@empty
<p class="mu">Belum ada transaksi.</p>
@endforelse
@endsection