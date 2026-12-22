@extends('adminlte::page')

@section('title', 'Admin RakitPC')

@section('content_header')
    <h1>@yield('title')</h1>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
@stop