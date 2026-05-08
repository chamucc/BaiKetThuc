@extends('layouts.app')
@section('title', 'Tìm kiếm: ' . $keyword)

@section('content')
<div class="container my-5">
    <h4 class="fw-bold mb-1">Kết quả tìm kiếm</h4>
    <p class="text-muted mb-4">Từ khóa: "<strong>{{ $keyword }}</strong>" — {{ $products->total() }} sản phẩm</p>

    <div class="row g-3">
        @forelse($products as $product)
            @include('partials.product-card', ['product' => $product])
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-search text-muted" style="font-size:3rem"></i>
                <p class="text-muted mt-3">Không tìm thấy sản phẩm nào.</p>
                <a href="{{ route('home') }}" class="btn btn-wine">Về trang chủ</a>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->appends(['q' => $keyword])->links() }}</div>
</div>
@endsection
