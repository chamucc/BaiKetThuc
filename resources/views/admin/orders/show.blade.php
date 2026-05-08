@extends('layouts.admin')
@section('title', 'Chi tiết đơn hàng')
@section('page-title', 'Đơn hàng: ' . $order->order_number)

@section('content')
<div class="row g-4">
    <div class="col-md-8">
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Sản phẩm</h6>
                <table class="table table-sm">
                    <thead class="table-light">
                        <tr><th>Sản phẩm</th><th class="text-center">SL</th><th class="text-end">Đơn giá</th><th class="text-end">Thành tiền</th></tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->price) }}đ</td>
                            <td class="text-end">{{ number_format($item->subtotal) }}đ</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr><td colspan="3" class="text-end text-muted">Tạm tính</td><td class="text-end">{{ number_format($order->subtotal) }}đ</td></tr>
                        @if($order->discount > 0)
                        <tr><td colspan="3" class="text-end text-success">Giảm giá ({{ $order->coupon_code }})</td><td class="text-end text-success">-{{ number_format($order->discount) }}đ</td></tr>
                        @endif
                        <tr><td colspan="3" class="text-end text-muted">Phí ship</td><td class="text-end">{{ $order->shipping_fee > 0 ? number_format($order->shipping_fee).'đ' : 'Miễn phí' }}</td></tr>
                        <tr class="fw-bold"><td colspan="3" class="text-end">Tổng cộng</td><td class="text-end text-danger">{{ number_format($order->total) }}đ</td></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        {{-- Status update --}}
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Cập nhật trạng thái</h6>
                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                    @csrf @method('PATCH')
                    <select name="status" class="form-select mb-2">
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-wine w-100">Cập nhật</button>
                </form>
            </div>
        </div>

        {{-- Order info --}}
        <div class="card mb-3">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Thông tin đơn hàng</h6>
                <p class="mb-1"><strong>Mã đơn:</strong> {{ $order->order_number }}</p>
                <p class="mb-1"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <p class="mb-1"><strong>Trạng thái:</strong>
                    <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                </p>
                @if($order->note)
                    <p class="mb-0"><strong>Ghi chú:</strong> {{ $order->note }}</p>
                @endif
            </div>
        </div>

        {{-- Customer info --}}
        <div class="card">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Thông tin khách hàng</h6>
                <p class="mb-1"><strong>Tên:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p class="mb-1"><strong>SĐT:</strong> {{ $order->customer_phone }}</p>
                <p class="mb-0"><strong>Địa chỉ:</strong> {{ $order->customer_address }}</p>
            </div>
        </div>
    </div>
</div>

<a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary mt-3">
    <i class="bi bi-arrow-left me-1"></i>Quay lại
</a>
@endsection
