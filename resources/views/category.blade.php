@extends('layouts.app')
@section('title', $category->name)

@section('content')
<div class="container my-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active">{{ $category->name }}</li>
        </ol>
    </nav>

    <h4 class="fw-bold mb-1">{{ $category->name }}</h4>
    @if($category->description)
        <p class="text-muted mb-4">{{ $category->description }}</p>
    @endif

    <div class="row g-3">
        @forelse($products as $product)
            @include('partials.product-card', ['product' => $product])
        @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-box text-muted" style="font-size:3rem"></i>
                <p class="text-muted mt-3">Danh mục này chưa có sản phẩm.</p>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $products->links() }}</div>
</div>
@endsection
