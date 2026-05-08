@extends('layouts.admin')
@section('title', 'Sửa danh mục')
@section('page-title', 'Sửa danh mục: ' . $category->name)

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.categories._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-wine"><i class="bi bi-save me-1"></i>Cập nhật</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
