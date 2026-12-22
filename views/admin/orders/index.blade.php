@extends('layouts.adminlte')
@section('title', 'Daftar Pesanan')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Semua Pesanan & Ulasan</h3>
    </div>
    <div class="card-body table-responsive p-0">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th style="min-width: 250px;">Ulasan Pembeli</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $o)
                <tr>
                    <td>{{ $o->kode }}</td>
                    <td>{{ tgl_id($o->tgl) }}</td>
                    <td>{{ $o->user->nama ?? $o->user->name }}</td>
                    <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                    <td>
                        @if($o->status === 'Lunas')
                            <span class="badge text-bg-success">Lunas</span>
                        @else
                            <span class="badge text-bg-warning">Menunggu</span>
                            <form method="POST" action="{{ route('admin.pesanan.lunas', $o) }}" class="mt-2">
                                @csrf @method('PATCH')
                                <button class="btn btn-success btn-sm w-100">Tandai Lunas</button>
                            </form>
                        @endif
                    </td>
                    <td>
                        {{-- Looping setiap barang di dalam pesanan --}}
                        @foreach($o->items as $item)
                            <div class="mb-2 pb-2 border-bottom">
                                <strong class="d-block text-truncate" style="max-width: 200px;">{{ $item->nama }}</strong>
                                
                                @php
                                    // Cari ulasan KHUSUS untuk pesanan (invoice) ini
                                    $userReview = $item->product 
                                        ? $item->product->reviews->where('user_id', $o->user_id)->where('order_id', $o->id)->first() 
                                        : null;
                                @endphp

                                @if($userReview)
                                    <span class="text-warning">
                                        @for($i = 0; $i < 5; $i++)
                                            {{ $i < $userReview->rating ? '★' : '☆' }}
                                        @endfor
                                    </span>
                                    <br>
                                    <span class="text-muted small">"{{ $userReview->teks }}"</span>
                                @else
                                    <span class="text-muted small fst-italic">Belum ada ulasan</span>
                                @endif
                            </div>
                        @endforeach
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection