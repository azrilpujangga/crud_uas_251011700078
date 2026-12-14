@extends('layouts.admin')

@section('title', 'Edit Banner')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h5 class="fw-bold mb-4">Edit Banner Konser</h5>
        <form action="{{ route('banner.update', $banner) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('banner._form')
        </form>
    </div>
</div>
@endsection