@extends('layouts.app')
@section('title', 'Đơn hàng của tôi')

@section('content')
<div class="container my-5">
    <h4 class="fw-bold mb-4"><i class="bi bi-bag me-2"></i>Đơn hàng của tôi</h4>

    @if($orders->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-bag-x text-muted" style="font-size:3rem"></i>
            <p class="text-muted mt-3">Bạn chưa có đơn hàng nào.</p>
            <a href="{{ route('home') }}" class="btn btn-wine">Mua sắm ngay</a>
        </div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th class="text-center">Sản phẩm</th>
                            <th class="text-end">Tổng tiền</th>
                            <th class="text-center">Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td class="fw-semibold">{{ $order->order_number }}</td>
                            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            <td class="text-center">{{ $order->items->count() }} sản phẩm</td>
                            <td class="text-end fw-bold text-danger">{{ number_format($order->total) }}đ</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                            </td>
                            <td>
                                <a href="{{ route('customer.order.detail', $order->order_number) }}"
                                   class="btn btn-sm btn-outline-primary">Chi tiết</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection
