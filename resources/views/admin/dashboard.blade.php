@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-primary">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Tổng đơn hàng</div>
                    <div class="fs-3 fw-bold">{{ number_format($totalOrders) }}</div>
                </div>
                <i class="bi bi-bag-check fs-1 text-primary opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-success">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Doanh thu</div>
                    <div class="fs-3 fw-bold">{{ number_format($totalRevenue / 1000000, 1) }}M</div>
                </div>
                <i class="bi bi-currency-dollar fs-1 text-success opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-warning">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Sản phẩm</div>
                    <div class="fs-3 fw-bold">{{ number_format($totalProducts) }}</div>
                </div>
                <i class="bi bi-box-seam fs-1 text-warning opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card border-info">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Khách hàng</div>
                    <div class="fs-3 fw-bold">{{ number_format($totalUsers) }}</div>
                </div>
                <i class="bi bi-people fs-1 text-info opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Order status --}}
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-3">Trạng thái đơn hàng</h6>
                @foreach(\App\Models\Order::$statuses as $key => $label)
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge bg-{{ \App\Models\Order::$statusColors[$key] }}">{{ $label }}</span>
                    <span class="fw-bold">{{ $orderStats[$key] }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Recent orders --}}
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <h6 class="fw-bold mb-0">Đơn hàng gần đây</h6>
                    <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">Xem tất cả</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead class="table-light">
                            <tr><th>Mã đơn</th><th>Khách hàng</th><th class="text-end">Tổng</th><th class="text-center">Trạng thái</th></tr>
                        </thead>
                        <tbody>
                            @foreach($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td>{{ $order->customer_name }}</td>
                                <td class="text-end">{{ number_format($order->total) }}đ</td>
                                <td class="text-center">
                                    <span class="badge bg-{{ $order->status_color }}">{{ $order->status_label }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
