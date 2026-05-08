@extends('layouts.app')
@section('title', $product->name)

@section('content')
<div class="container my-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            @if($product->category)
                <li class="breadcrumb-item"><a href="{{ route('category', $product->category->slug) }}">{{ $product->category->name }}</a></li>
            @endif
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-5">
        {{-- Image --}}
        <div class="col-md-5">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" class="img-fluid rounded shadow" alt="{{ $product->name }}">
            @else
                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height:400px">
                    <i class="bi bi-image text-secondary" style="font-size:5rem"></i>
                </div>
            @endif
        </div>

        {{-- Info --}}
        <div class="col-md-7">
            <span class="badge bg-secondary mb-2">{{ $product->category->name ?? '' }}</span>
            <h2 class="fw-bold">{{ $product->name }}</h2>

            <div class="mb-3">
                @if($product->sale_price)
                    <span class="fs-3 fw-bold text-danger">{{ number_format($product->sale_price) }}đ</span>
                    <span class="fs-5 text-muted text-decoration-line-through ms-2">{{ number_format($product->price) }}đ</span>
                    <span class="badge badge-sale ms-2">-{{ $product->discount_percent }}%</span>
                @else
                    <span class="fs-3 fw-bold text-dark">{{ number_format($product->price) }}đ</span>
                @endif
            </div>

            <div class="row g-2 mb-3 text-muted small">
                @if($product->origin)
                    <div class="col-6"><i class="bi bi-geo-alt me-1"></i>Xuất xứ: <strong>{{ $product->origin }}</strong></div>
                @endif
                @if($product->alcohol)
                    <div class="col-6"><i class="bi bi-droplet me-1"></i>Độ cồn: <strong>{{ $product->alcohol }}%</strong></div>
                @endif
                @if($product->volume)
                    <div class="col-6"><i class="bi bi-cup me-1"></i>Dung tích: <strong>{{ $product->volume }}</strong></div>
                @endif
                <div class="col-6">
                    <i class="bi bi-box me-1"></i>Tồn kho:
                    <strong class="{{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
                        {{ $product->stock > 0 ? $product->stock . ' sản phẩm' : 'Hết hàng' }}
                    </strong>
                </div>
            </div>

            @if($product->description)
                <p class="text-muted">{{ $product->description }}</p>
            @endif

            @if($product->stock > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2 align-items-center mt-3">
                @csrf
                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                       class="form-control" style="width:80px">
                <button class="btn btn-wine btn-lg flex-grow-1">
                    <i class="bi bi-cart-plus me-2"></i>Thêm vào giỏ
                </button>
                @auth
                <form action="{{ route('wishlist.toggle', $product->id) }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-danger btn-lg" title="Yêu thích">
                        <i class="bi bi-heart"></i>
                    </button>
                </form>
                @endauth
            </form>
            @else
                <button class="btn btn-secondary btn-lg mt-3" disabled>Hết hàng</button>
            @endif
        </div>
    </div>

    {{-- Related --}}
    @if($related->count())
    <div class="mt-5">
        <h5 class="fw-bold mb-3">Sản phẩm liên quan</h5>
        <div class="row g-3">
            @foreach($related as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
