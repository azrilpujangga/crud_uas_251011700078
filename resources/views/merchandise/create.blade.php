@extends('layouts.admin')

@section('title', 'Tambah Merchandise')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Tambah Data Merchandise</h5>
        <form action="{{ route('merchandise.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('merchandise._form')
        </form>
    </div>
</div>
@endsection