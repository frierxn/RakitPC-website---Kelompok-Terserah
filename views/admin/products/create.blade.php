@extends('layouts.adminlte')
@section('title', 'Tambah Produk – Admin')

@section('content')
<h2>Tambah Produk</h2>
<form class="box" method="POST" action="{{ route('admin.produk.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.products._form', ['produk' => null])
</form>
@endsection