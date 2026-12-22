@extends('layouts.app')
@section('title', 'Produk – RakitPC')

@section('content')
<div class="lay">
    <aside>
        <h3 class="ft">Filter</h3>
        <form method="GET" action="{{ route('katalog') }}">
            <div class="fb">
                <b>Ketersediaan</b>
                <form method="GET" action="{{ route('katalog') }}">
                    <!-- pertahankan input pencarian & kategori jika ada -->
                    <input type="hidden" name="q" value="{{ $q }}">
                    <input type="hidden" name="c" value="{{ $cat }}">

                    <div class="fb">
                        <b>Ketersediaan</b>
                        
                        <!-- Tersedia -->
                        <label class="ck" style="cursor: pointer;">
                            <input type="radio" name="st" value="in" @checked($st === 'in') onchange="this.form.submit()"> 
                            Tersedia ({{ $totalIn }})
                        </label>
                        
                        <!-- Stok habis -->
                        <label class="ck" style="cursor: pointer;">
                            <input type="radio" name="st" value="out" @checked($st === 'out') onchange="this.form.submit()"> 
                            Stok habis ({{ $totalOut }})
                        </label>
                        
                        <!-- Opsi Semua (Opsional, agar bisa membatalkan filter) -->
                        <label class="ck" style="cursor: pointer;">
                            <input type="radio" name="st" value="" @checked(!$st) onchange="this.form.submit()"> 
                            Semua Stok
                        </label>
                    </div>
                    
                    <!-- sisanya (kategori & harga) biarkan saja -->
                </form>
            </div>
            <div class="fb">
                <b>Kategori</b>
                <a href="{{ route('katalog') }}" class="lk {{ !$cat ? 'on' : '' }}">Semua</a>
                @foreach($categories as $c)
                    <a href="{{ route('katalog', ['c' => $c->nama]) }}" class="lk {{ $cat === $c->nama ? 'on' : '' }}">{{ $c->nama }}</a>
                @endforeach
            </div>
            <div class="fb">
                <b>Rentang Harga</b>
                <div class="row">
                    <input type="number" name="min" value="{{ $min ?: '' }}" placeholder="Min">
                    <input type="number" name="max" value="{{ $max ?: '' }}" placeholder="Max">
                </div>
            </div>
            <button class="btn s" type="submit">Terapkan</button>
        </form>
    </aside>

    <section>
        <h2>Produk</h2>
        <form method="GET" class="bar">
            <input name="q" placeholder="Cari produk (Enter)" value="{{ $q }}">
        </form>
        <div class="grid">
            @forelse($products as $product)
                <x-product-card :product="$product" />
            @empty
                <p class="mu">Produk tidak ditemukan.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection