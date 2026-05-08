@extends('layouts.admin')
@section('title', 'Sửa sản phẩm')
@section('page-title', 'Sửa sản phẩm: ' . $product->name)

@section('content')
<div class="card">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.products._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-wine"><i class="bi bi-save me-1"></i>Cập nhật</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
