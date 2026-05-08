@extends('layouts.admin')
@section('title', 'Thêm người dùng')
@section('page-title', 'Thêm người dùng mới')

@section('content')
<div class="card" style="max-width:600px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>
        @endif
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            @include('admin.users._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-wine"><i class="bi bi-save me-1"></i>Lưu</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
