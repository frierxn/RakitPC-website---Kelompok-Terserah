@props(['product'])

<div class="pc">
    <a href="{{ route('produk.show', $product) }}" class="pic">
        @if($product->img)
            <img src="{{ Storage::url($product->img) }}" alt="{{ $product->nama }}">
        @else
            <span>{{ $product->category->icon ?? '📦' }}</span>
        @endif
    </a>
    <div class="mu sm">{{ $product->category->nama }}</div>
    <div class="nm">{{ $product->nama }}</div>
    <div>{{ rp($product->harga) }}</div>
    <div class="mu sm">{{ $product->stok ? 'Stok '.$product->stok : 'Stok habis' }}</div>
    <form method="POST" action="{{ route('cart.store') }}">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <button class="btn s" @disabled(!$product->stok)>Tambah ke keranjang</button>
    </form>
</div>