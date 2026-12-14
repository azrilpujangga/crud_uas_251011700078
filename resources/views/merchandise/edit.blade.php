@extends('layouts.admin')

@section('title', 'Edit Merchandise')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Edit Data Merchandise</h5>
        <form action="{{ route('merchandise.update', $merchandise) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('merchandise._form')
        </form>
    </div>
</div>
@endsection