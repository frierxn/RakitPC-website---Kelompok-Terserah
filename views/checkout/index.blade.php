@extends('layouts.app')
@section('title', 'Checkout – RakitPC')

@section('content')
<h2>Checkout</h2>

<div class="lay2">
    <form class="fm box" method="POST" action="{{ route('checkout.store') }}">
        @csrf
        <h4>Kontak</h4>
        <input value="{{ auth()->user()->email }}" disabled>
        <input value="{{ auth()->user()->hp }}" disabled>

        <h4 style="margin-top:14px">Alamat Pengiriman</h4>
        <select name="address_id">
            @foreach($addresses as $a)
                <option value="{{ $a->id }}" @selected($a->utama)>{{ $a->label }} – {{ $a->teks }}</option>
            @endforeach
        </select>

        <h4 style="margin-top:14px">Pembayaran</h4>
        <select name="metode">
            <option>Transfer Bank BCA</option>
            <option>Transfer Bank Mandiri</option>
            <option>QRIS</option>
            <option>GoPay</option>
        </select>

        <div class="row" style="margin-top:10px">
            <button class="btn blk" name="mode" value="bayar">Bayar Sekarang</button>
            <button class="btn o" name="mode" value="nanti">Bayar Nanti</button>
        </div>
    </form>

    <form method="POST" action="{{ route('cart.clear') }}" onsubmit="return confirm('Yakin ingin membatalkan checkout dan mengosongkan keranjang?')" style="margin-top:8px;">
        @csrf @method('DELETE')
        <button class="btn" type="submit" style="width:100%; background: var(--er); color: white; border-color: var(--er);">Batal & Kosongkan Keranjang</button>
    </form>

    <div class="sum">
        <h4>Pesanan Anda ({{ $count }})</h4>
        @foreach($items as $item)
            <div class="row" style="margin:12px 0">
                <div style="flex:1">
                    <div class="nm">{{ $item->product->nama }}</div>
                    <div class="mu sm">({{ $item->qty }})</div>
                </div>
                <span>{{ rp($item->product->harga * $item->qty) }}</span>
            </div>
        @endforeach
        <hr>
        <div class="row sp nm"><span>Total</span><span>{{ rp($total) }}</span></div>
    </div>
</div>
@endsection