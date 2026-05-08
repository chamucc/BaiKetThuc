@extends('layouts.admin')
@section('title', 'Thêm mã giảm giá')
@section('page-title', 'Thêm mã giảm giá mới')

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        <form action="{{ route('admin.coupons.store') }}" method="POST">
            @csrf
            @include('admin.coupons._form')
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-wine">
                    <i class="bi bi-save me-1"></i>Lưu mã
                </button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
