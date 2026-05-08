@extends('layouts.app')
@section('title', 'WineShop - Trang chủ')

@section('content')

{{-- Hero Slider --}}
@if($slides->count())
<div id="heroSlider" class="carousel slide" data-bs-ride="carousel">
    <div class="carousel-inner">
        @foreach($slides as $i => $slide)
        <div class="carousel-item {{ $i === 0 ? 'active' : '' }}">
            <img src="{{ Storage::url($slide->image) }}" class="d-block w-100" style="height:480px;object-fit:cover" alt="{{ $slide->title }}">
            <div class="carousel-caption d-none d-md-block">
                <h2 class="fw-bold">{{ $slide->title }}</h2>
                @if($slide->subtitle)<p>{{ $slide->subtitle }}</p>@endif
                @if($slide->link)<a href="{{ $slide->link }}" class="btn btn-wine">Xem ngay</a>@endif
            </div>
        </div>
        @endforeach
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroSlider" data-bs-slide="prev">
        <span class="carousel-control-prev-icon"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroSlider" data-bs-slide="next">
        <span class="carousel-control-next-icon"></span>
    </button>
</div>
@else
<div class="bg-dark text-white text-center py-5" style="background: linear-gradient(135deg,#2c1a1a,#7b1c2e) !important;">
    <div class="container py-4">
        <h1 class="display-4 fw-bold">Rượu Vang Cao Cấp</h1>
        <p class="lead">Nhập khẩu từ các vùng nổi tiếng thế giới</p>
        <a href="#products" class="btn btn-light btn-lg mt-2">Khám phá ngay</a>
    </div>
</div>
@endif

<div class="container my-5">

    {{-- Categories --}}
    @if($categories->count())
    <h4 class="fw-bold mb-3">Danh mục sản phẩm</h4>
    <div class="row g-3 mb-5">
        @foreach($categories as $cat)
        <div class="col-6 col-md-3 col-lg-2">
            <a href="{{ route('category', $cat->slug) }}" class="text-decoration-none">
                <div class="card text-center p-3 h-100 product-card">
                    @if($cat->image)
                        <img src="{{ Storage::url($cat->image) }}" class="rounded-circle mx-auto mb-2" width="64" height="64" style="object-fit:cover">
                    @else
                        <div class="rounded-circle bg-secondary mx-auto mb-2 d-flex align-items-center justify-content-center" style="width:64px;height:64px">
                            <i class="bi bi-tags text-white fs-4"></i>
                        </div>
                    @endif
                    <small class="fw-semibold text-dark">{{ $cat->name }}</small>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @endif

    {{-- New Products --}}
    @if($newProducts->count())
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Sản phẩm mới</h4>
    </div>
    <div class="row g-3 mb-5">
        @foreach($newProducts as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
    @endif

    {{-- Sale Products --}}
    @if($saleProducts->count())
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0 text-danger">🔥 Đang giảm giá</h4>
    </div>
    <div class="row g-3 mb-5">
        @foreach($saleProducts as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
    @endif

    {{-- Featured Products --}}
    @if($featuredProducts->count())
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">⭐ Nổi bật</h4>
    </div>
    <div class="row g-3 mb-5">
        @foreach($featuredProducts as $product)
            @include('partials.product-card', ['product' => $product])
        @endforeach
    </div>
    @endif

    {{-- All Products --}}
    <div id="products">
        <h4 class="fw-bold mb-3">Tất cả sản phẩm</h4>
        <div class="row g-3">
            @forelse($allProducts as $product)
                @include('partials.product-card', ['product' => $product])
            @empty
                <p class="text-muted">Chưa có sản phẩm nào.</p>
            @endforelse
        </div>
        <div class="mt-4">{{ $allProducts->links() }}</div>
    </div>

</div>
@endsection
