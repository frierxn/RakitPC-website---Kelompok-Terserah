@extends('layouts.app')
@section('title', 'Keranjang – RakitPC')

@section('content')
<h2>Keranjang Belanja</h2>

@if($items->isEmpty())
    <div class="box">
        <p class="mu">Keranjang masih kosong.</p>
        <a class="btn" href="{{ route('katalog') }}">Mulai belanja</a>
    </div>
@else
<div class="lay2">
    <div class="box">
        @foreach($items as $item)
        <div class="ci2">
            <div class="pic th">
                @if($item->product->img)
                    <img src="{{ Storage::url($item->product->img) }}">
                @else
                    <span>{{ $item->product->category->icon }}</span>
                @endif
            </div>
            <div>
                <div class="nm">{{ $item->product->nama }}</div>
                <div class="mu sm">{{ $item->product->category->nama }} · {{ rp($item->product->harga) }}</div>
                <form method="POST" action="{{ route('cart.destroy', $item) }}">
                    @csrf @method('DELETE')
                    <button class="lnk">Hapus</button>
                </form>
            </div>
            <div class="qt">
                <form method="POST" action="{{ route('cart.update', $item) }}" style="display:inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="delta" value="-1">
                    <button>−</button>
                </form>
                <b>{{ $item->qty }}</b>
                <form method="POST" action="{{ route('cart.update', $item) }}" style="display:inline">
                    @csrf @method('PATCH')
                    <input type="hidden" name="delta" value="1">
                    <button>+</button>
                </form>
            </div>
            <div class="nm">{{ rp($item->product->harga * $item->qty) }}</div>
        </div>
        @endforeach
    </div>

    <div class="sum">
        <h4>Ringkasan Pesanan</h4>
        <div class="row sp"><span class="mu">Subtotal</span><span>{{ rp($subtotal) }}</span></div>
        <hr>
        <div class="row sp tot"><span>Total</span><span>{{ rp($subtotal) }}</span></div>
        <form method="GET" action="{{ route('checkout.index') }}">
            <button class="btn" style="width:100%">Lanjut ke Checkout</button>
        </form>
    </div>
</div>
@endif
@endsection