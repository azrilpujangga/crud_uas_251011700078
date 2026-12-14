@extends('layouts.admin')

@section('title', 'Tambah Banner')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Tambah Banner Konser</h5>
        <form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('banner._form')
        </form>
    </div>
</div>
@endsection