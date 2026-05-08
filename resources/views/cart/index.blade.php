@extends('layouts.app')
@section('title', 'Giỏ hàng')

@section('content')
<div class="container my-5">
    <h4 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Giỏ hàng</h4>

    @if(empty($cart))
        <div class="text-center py-5">
            <i class="bi bi-cart-x text-muted" style="font-size:4rem"></i>
            <p class="text-muted mt-3 fs-5">Giỏ hàng của bạn đang trống.</p>
            <a href="{{ route('home') }}" class="btn btn-wine">Tiếp tục mua sắm</a>
        </div>
    @else
        <form action="{{ route('cart.update') }}" method="POST">
            @csrf
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Sản phẩm</th>
                            <th class="text-center">Đơn giá</th>
                            <th class="text-center" style="width:130px">Số lượng</th>
                            <th class="text-center">Thành tiền</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cart as $id => $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    @if($item['image'])
                                        <img src="{{ Storage::url($item['image']) }}" width="60" height="60" style="object-fit:cover" class="rounded">
                                    @endif
                                    <span class="fw-semibold">{{ $item['name'] }}</span>
                                </div>
                            </td>
                            <td class="text-center">{{ number_format($item['price']) }}đ</td>
                            <td class="text-center">
                                <input type="number" name="quantities[{{ $id }}]" value="{{ $item['quantity'] }}"
                                       min="0" class="form-control form-control-sm text-center" style="width:70px;margin:auto">
                            </td>
                            <td class="text-center fw-bold">{{ number_format($item['price'] * $item['quantity']) }}đ</td>
                            <td class="text-center">
                                <a href="{{ route('cart.remove', $id) }}" class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('Xóa sản phẩm này?')">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Tiếp tục mua
                </a>
                <div class="d-flex gap-2 align-items-center">
                    <span class="fs-5">Tổng: <strong class="text-danger">{{ number_format($total) }}đ</strong></span>
                    <button type="submit" class="btn btn-outline-primary">Cập nhật</button>
                    <a href="{{ route('cart.checkout') }}" class="btn btn-wine">
                        Thanh toán <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </form>
    @endif
</div>
@endsection
