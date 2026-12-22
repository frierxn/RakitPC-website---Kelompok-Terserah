@extends('layouts.app')
@section('title', $product->nama . ' – RakitPC')

@section('content')
<a href="{{ route('katalog') }}" style="display:inline-block; margin-bottom:20px;">← Kembali ke katalog</a>

<div class="lay2">
    <!-- Bagian Kiri: Gambar -->
    <div class="pic big" style="height: 400px; background: var(--sf); border: 1px solid var(--br); border-radius: 12px;">
        @if($product->img)
            <img src="{{ Storage::url($product->img) }}" alt="{{ $product->nama }}">
        @else
            <span style="font-size: 100px;">{{ $product->category->icon ?? '📦' }}</span>
        @endif
    </div>

    <!-- Bagian Kanan: Info & Form -->
    <div class="box" style="display:flex; flex-direction:column; gap:10px; height: 100%;">
        <div class="mu sm">{{ $product->category->nama }}</div>
        <h2 style="margin:0">{{ $product->nama }}</h2>
        
        <div class="nm" style="font-size: 24px;">{{ rp($product->harga) }}</div>
        
        <div class="mu">
            Stok: {{ $product->stok > 0 ? $product->stok . ' tersedia' : 'Habis' }}
            @if($product->reviews->count() > 0)
                · <span class="star">{{ stars($product->reviews->avg('rating')) }}</span> ({{ $product->reviews->count() }} ulasan)
            @endif
        </div>

        <p style="margin-top: 10px;">{{ $product->spek }}</p>

        <form method="POST" action="{{ route('cart.store') }}" style="margin-top: auto;">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">
            <button class="btn blk" style="width: 100%;" @disabled(!$product->stok)>
                Tambah ke keranjang
            </button>
        </form>
    </div>
</div>

<!-- Bagian Ulasan Pelanggan -->
<div class="box" style="margin-top: 24px;">
    <h3>Ulasan Pembeli ({{ $product->reviews->count() }})</h3>
    
    @forelse($product->reviews as $review)
        <div class="rv">
            <div class="row sp">
                <b>{{ $review->user->nama ?? $review->user->name }}</b>
                <span class="star">{{ stars($review->rating) }}</span>
            </div>
            <div style="margin: 5px 0;">{{ $review->teks }}</div>
            <div class="mu sm">{{ tgl_id($review->tgl) }}</div>
        </div>
    @empty
        <p class="mu">Belum ada ulasan untuk produk ini.</p>
    @endforelse
</div>
@endsection