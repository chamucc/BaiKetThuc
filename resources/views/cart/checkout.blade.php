@extends('layouts.app')
@section('title', 'Thanh toán')

@section('content')
<div class="container my-5">
    <h4 class="fw-bold mb-4"><i class="bi bi-credit-card me-2"></i>Thanh toán</h4>

    <div class="row g-4">
        {{-- Form thông tin giao hàng --}}
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Thông tin giao hàng</h5>

                    <form action="{{ route('cart.place-order') }}" method="POST" id="checkoutForm">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Họ tên <span class="text-danger">*</span></label>
                                <input type="text" name="customer_name"
                                       class="form-control @error('customer_name') is-invalid @enderror"
                                       value="{{ old('customer_name', $user?->name) }}" required>
                                @error('customer_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="customer_email"
                                       class="form-control @error('customer_email') is-invalid @enderror"
                                       value="{{ old('customer_email', $user?->email) }}" required>
                                @error('customer_email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" name="customer_phone"
                                       class="form-control @error('customer_phone') is-invalid @enderror"
                                       value="{{ old('customer_phone', $user?->phone) }}" required>
                                @error('customer_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                                <textarea name="customer_address" rows="2"
                                          class="form-control @error('customer_address') is-invalid @enderror"
                                          required>{{ old('customer_address', $user?->address) }}</textarea>
                                @error('customer_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label">Ghi chú</label>
                                <textarea name="note" rows="2" class="form-control"
                                          placeholder="Ghi chú cho đơn hàng...">{{ old('note') }}</textarea>
                            </div>
                        </div>
                    </form>

                    {{-- ── Mã giảm giá (form riêng, NGOÀI checkoutForm) ── --}}
                    <hr class="my-4">
                    <h6 class="fw-bold mb-2"><i class="bi bi-ticket-perforated me-1"></i>Mã giảm giá</h6>

                    @if($couponCode)
                        <div class="alert alert-success d-flex justify-content-between align-items-center py-2 mb-0">
                            <span>
                                <i class="bi bi-tag-fill me-1"></i>
                                Đã áp dụng: <strong>{{ $couponCode }}</strong>
                                — Giảm <strong>{{ number_format($discount) }}đ</strong>
                            </span>
                            <a href="{{ route('cart.coupon.remove') }}" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-x-lg"></i> Xóa
                            </a>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon') }}" method="POST"
                              id="couponForm" class="d-flex gap-2">
                            @csrf
                            <input type="text" name="coupon_code" id="couponInput"
                                   class="form-control text-uppercase"
                                   placeholder="Nhập mã giảm giá..."
                                   value="{{ old('coupon_code') }}"
                                   style="letter-spacing:1px">
                            <button type="submit" class="btn btn-outline-primary text-nowrap">
                                <i class="bi bi-check2 me-1"></i>Áp dụng
                            </button>
                        </form>
                        @if(session('error'))
                            <div class="text-danger small mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i>{{ session('error') }}
                            </div>
                        @endif
                    @endif

                    {{-- Nút đặt hàng --}}
                    <button type="submit" form="checkoutForm" class="btn btn-wine w-100 mt-4 btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Đặt hàng
                    </button>
                </div>
            </div>
        </div>

        {{-- Tóm tắt đơn hàng --}}
        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Đơn hàng của bạn</h5>

                    @foreach($cart as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-truncate me-2" style="max-width:200px">
                            {{ $item['name'] }}
                            <span class="text-muted">x{{ $item['quantity'] }}</span>
                        </span>
                        <span class="text-nowrap">{{ number_format($item['price'] * $item['quantity']) }}đ</span>
                    </div>
                    @endforeach

                    <hr>
                    <div class="d-flex justify-content-between text-muted mb-1">
                        <span>Tạm tính</span>
                        <span>{{ number_format($subtotal) }}đ</span>
                    </div>
                    @if($discount > 0)
                    <div class="d-flex justify-content-between text-success mb-1">
                        <span><i class="bi bi-tag me-1"></i>Giảm giá ({{ $couponCode }})</span>
                        <span>-{{ number_format($discount) }}đ</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between text-muted mb-1">
                        <span>Phí vận chuyển</span>
                        <span>{{ $shippingFee > 0 ? number_format($shippingFee).'đ' : 'Miễn phí' }}</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Tổng cộng</span>
                        <span class="text-danger">{{ number_format($total) }}đ</span>
                    </div>
                    <small class="text-muted d-block mt-2">
                        <i class="bi bi-truck me-1"></i>Miễn phí ship cho đơn từ 500.000đ
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Auto uppercase mã coupon
const couponInput = document.getElementById('couponInput');
if (couponInput) {
    couponInput.addEventListener('input', function () {
        const pos = this.selectionStart;
        this.value = this.value.toUpperCase();
        this.setSelectionRange(pos, pos);
    });
}
</script>
@endpush
