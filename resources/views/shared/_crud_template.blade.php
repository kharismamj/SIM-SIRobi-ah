{{-- Template CRUD yang bisa digunakan untuk semua model --}}
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 style="color: var(--lilac-400);"><i class="bi {{ $icon }} me-2"></i>{{ $title }}</h2>
    @if(isset($createRoute))
    <a href="{{ $createRoute }}" class="btn btn-lilac"><i class="bi bi-plus-circle me-2"></i>Tambah</a>
    @endif
</div>
@yield('main-content')
@endsection










