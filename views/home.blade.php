@extends('layouts.app')
@section('title', 'Home – RakitPC')

@section('content')
<section class="hero2">
    <h1>Rakit PC impianmu dengan komponen terbaik</h1>
    <p class="mu">Processor, VGA, RAM, storage, dan komponen lainnya.</p>
    <form action="{{ route('katalog') }}" method="GET" class="srch">
        <input name="q" placeholder="Cari komponen...">
        <button class="btn">Cari</button>
    </form>
</section>

<h2>Kategori</h2>
<div class="chips">
    @foreach($categories as $cat)
        <a class="chip" href="{{ route('katalog', ['c' => $cat->nama]) }}">{{ $cat->icon }} {{ $cat->nama }}</a>
    @endforeach
</div>

<div class="row sp" style="margin-top:34px">
    <h2>Produk Terbaru</h2>
    <a href="{{ route('katalog') }}">Lihat semua</a>
</div>
<div class="grid">
    @foreach($products as $product)
        <x-product-card :product="$product" />
    @endforeach
</div>
@endsection