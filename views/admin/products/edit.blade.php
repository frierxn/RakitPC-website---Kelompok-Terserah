@extends('layouts.adminlte')
@section('title', 'Edit Produk – Admin')

@section('content')
<h2>Edit Produk</h2>
<form class="box" method="POST" action="{{ route('admin.produk.update', $produk) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.products._form', ['produk' => $produk])
</form>
@endsection