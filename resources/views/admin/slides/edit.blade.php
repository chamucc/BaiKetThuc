@extends('layouts.admin')
@section('title', 'Sửa slide')
@section('page-title', 'Sửa slide: ' . $slide->title)

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('admin.slides.update', $slide) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            @include('admin.slides._form', ['isEdit' => true])
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-wine">
                    <i class="bi bi-save me-1"></i>Cập nhật
                </button>
                <a href="{{ route('admin.slides.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
