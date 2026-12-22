@extends('layouts.adminlte')
@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-primary">
            <div class="inner">
                <h3>{{ $totalProducts }}</h3>
                <p>Total Produk</p>
            </div>
            <div class="icon"><i class="bi bi-box-seam"></i></div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-success">
            <div class="inner">
                <h3>{{ $totalOrders }}</h3>
                <p>Total Pesanan</p>
            </div>
            <div class="icon"><i class="bi bi-cart-check"></i></div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-warning">
            <div class="inner">
                <h3>Rp {{ number_format($revenue, 0, ',', '.') }}</h3>
                <p>Pendapatan (Lunas)</p>
            </div>
            <div class="icon"><i class="bi bi-wallet2"></i></div>
        </div>
    </div>
    
    <div class="col-lg-3 col-6">
        <div class="small-box text-bg-danger">
            <div class="inner">
                <h3>{{ $customers }}</h3>
                <p>Pelanggan</p>
            </div>
            <div class="icon"><i class="bi bi-people"></i></div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card card-danger card-outline">
            <div class="card-header">
                <h3 class="card-title">Stok Menipis (≤ 5)</h3>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Sisa Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lowStock as $p)
                            <tr>
                                <td>{{ $p->nama }}</td>
                                <td><span class="badge text-bg-danger">{{ $p->stok }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="text-center">Semua stok aman.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection