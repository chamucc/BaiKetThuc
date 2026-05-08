@extends('layouts.admin')
@section('title', 'Sửa mã giảm giá')
@section('page-title', 'Sửa mã: ' . $coupon->code)

@section('content')
<div class="card" style="max-width:700px">
    <div class="card-body p-4">
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
            </div>
        @endif

        {{-- Thống kê sử dụng --}}
        <div class="alert alert-light border mb-4">
            <div class="row text-center g-2">
                <div class="col-4">
                    <div class="fw-bold fs-5 text-primary">{{ $coupon->used_count }}</div>
                    <small class="text-muted">Lần đã dùng</small>
                </div>
                <div class="col-4">
                    <div class="fw-bold fs-5">{{ $coupon->max_uses ?? '∞' }}</div>
                    <small class="text-muted">Tối đa</small>
                </div>
                <div class="col-4">
                    <div class="fw-bold fs-5 {{ $coupon->isValid() ? 'text-success' : 'text-danger' }}">
                        {{ $coupon->isValid() ? 'Hợp lệ' : 'Không hợp lệ' }}
                    </div>
                    <small class="text-muted">Trạng thái</small>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.coupons.update', $coupon) }}" method="POST">
            @csrf @method('PUT')
            @include('admin.coupons._form', ['isEdit' => true])
            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-wine">
                    <i class="bi bi-save me-1"></i>Cập nhật
                </button>
                <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Hủy</a>
            </div>
        </form>
    </div>
</div>
@endsection
