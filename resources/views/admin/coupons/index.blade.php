@extends('layouts.admin')
@section('title', 'Mã giảm giá')
@section('page-title', 'Quản lý mã giảm giá')

@section('content')
<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <form class="d-flex gap-2" method="GET">
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Tìm mã..." value="{{ request('search') }}" style="width:180px">
                <select name="status" class="form-select form-select-sm" style="width:150px">
                    <option value="">Tất cả</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Đang hoạt động</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Đã tắt</option>
                </select>
                <button class="btn btn-sm btn-outline-primary">Lọc</button>
                @if(request()->hasAny(['search','status']))
                    <a href="{{ route('admin.coupons.index') }}" class="btn btn-sm btn-outline-secondary">Xóa lọc</a>
                @endif
            </form>
            <a href="{{ route('admin.coupons.create') }}" class="btn btn-sm btn-wine">
                <i class="bi bi-plus-lg me-1"></i>Thêm mã
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Mã</th>
                        <th>Loại</th>
                        <th class="text-end">Giá trị</th>
                        <th class="text-end">Đơn tối thiểu</th>
                        <th class="text-center">Đã dùng / Tối đa</th>
                        <th class="text-center">Hết hạn</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($coupons as $coupon)
                    @php
                        $expired  = $coupon->expires_at && $coupon->expires_at->isPast();
                        $maxedOut = $coupon->max_uses && $coupon->used_count >= $coupon->max_uses;
                        $valid    = $coupon->is_active && !$expired && !$maxedOut;
                    @endphp
                    <tr class="{{ !$valid ? 'table-secondary' : '' }}">
                        <td>
                            <span class="badge bg-dark fs-6 fw-bold font-monospace">{{ $coupon->code }}</span>
                        </td>
                        <td>
                            @if($coupon->type === 'percent')
                                <span class="badge bg-info text-dark">Phần trăm</span>
                            @else
                                <span class="badge bg-warning text-dark">Cố định</span>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-danger">
                            @if($coupon->type === 'percent')
                                {{ $coupon->value }}%
                            @else
                                {{ number_format($coupon->value) }}đ
                            @endif
                        </td>
                        <td class="text-end text-muted">
                            {{ $coupon->min_order > 0 ? number_format($coupon->min_order) . 'đ' : '—' }}
                        </td>
                        <td class="text-center">
                            <span class="{{ $maxedOut ? 'text-danger fw-bold' : '' }}">
                                {{ $coupon->used_count }}
                            </span>
                            /
                            <span class="text-muted">{{ $coupon->max_uses ?? '∞' }}</span>
                        </td>
                        <td class="text-center">
                            @if($coupon->expires_at)
                                <span class="{{ $expired ? 'text-danger' : 'text-muted' }} small">
                                    {{ $coupon->expires_at->format('d/m/Y') }}
                                    @if($expired) <br><small>(Hết hạn)</small> @endif
                                </span>
                            @else
                                <span class="text-muted">Không giới hạn</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('admin.coupons.toggle', $coupon) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit"
                                        class="badge border-0 bg-{{ $coupon->is_active ? 'success' : 'secondary' }}"
                                        style="cursor:pointer;font-size:.8rem;padding:.4em .7em"
                                        title="Nhấn để {{ $coupon->is_active ? 'tắt' : 'bật' }}">
                                    {{ $coupon->is_active ? 'Bật' : 'Tắt' }}
                                </button>
                            </form>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}"
                               class="btn btn-sm btn-outline-primary me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.coupons.destroy', $coupon) }}" method="POST"
                                  class="d-inline" onsubmit="return confirm('Xóa mã {{ $coupon->code }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Chưa có mã giảm giá nào.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $coupons->withQueryString()->links() }}
    </div>
</div>
@endsection
