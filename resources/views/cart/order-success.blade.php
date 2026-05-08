@extends('layouts.app')
@section('title', 'Đặt hàng thành công')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7 text-center">
            <div class="card shadow-sm p-5">
                <i class="bi bi-check-circle-fill text-success" style="font-size:4rem"></i>
                <h3 class="fw-bold mt-3">Đặt hàng thành công!</h3>
                <p class="text-muted">Cảm ơn bạn đã mua hàng. Chúng tôi sẽ liên hệ xác nhận sớm nhất.</p>
                <div class="alert alert-light text-start mt-3">
                    <div class="row g-2">
                        <div class="col-6"><strong>Mã đơn:</strong> {{ $order->order_number }}</div>
                        <div class="col-6"><strong>Trạng thái:</strong>
                            <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                        </div>
                        <div class="col-6"><strong>Khách hàng:</strong> {{ $order->customer_name }}</div>
                        <div class="col-6"><strong>Điện thoại:</strong> {{ $order->customer_phone }}</div>
                        <div class="col-12"><strong>Địa chỉ:</strong> {{ $order->customer_address }}</div>
                    </div>
                </div>

                <table class="table table-sm mt-3">
                    <thead class="table-light">
                        <tr><th>Sản phẩm</th><th class="text-center">SL</th><th class="text-end">Tiền</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->subtotal) }}đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        @if($order->discount > 0)
                        <tr><td colspan="2" class="text-end text-success">Giảm giá</td><td class="text-end text-success">-{{ number_format($order->discount) }}đ</td></tr>
                        @endif
                        <tr><td colspan="2" class="text-end text-muted">Phí ship</td><td class="text-end">{{ $order->shipping_fee > 0 ? number_format($order->shipping_fee).'đ' : 'Miễn phí' }}</td></tr>
                        <tr class="fw-bold"><td colspan="2" class="text-end">Tổng cộng</td><td class="text-end text-danger">{{ number_format($order->total) }}đ</td></tr>
                    </tfoot>
                </table>

                <div class="d-flex gap-2 justify-content-center mt-3">
                    <a href="{{ route('customer.orders') }}" class="btn btn-outline-primary">Xem đơn hàng</a>
                    <a href="{{ route('home') }}" class="btn btn-wine">Tiếp tục mua sắm</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
