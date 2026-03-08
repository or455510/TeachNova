@extends('layout.app')

@section('content')
<style>
    .product-main-image {
        width: 100%;
        height: 420px;
        object-fit: cover;
    }

    .review-item {
        display: flex;
        gap: 15px;
        margin-bottom: 25px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }

    .review-avatar {
        width: 90px;
        height: 90px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .review-content {
        flex: 1;
        min-width: 0;
    }

    .review-text {
        margin-bottom: 0;
        color: #444;
        line-height: 1.8;
        word-break: break-word;
        overflow-wrap: break-word;
        white-space: normal;
    }

    .related-card {
        background: #fff;
        border: 1px solid #81c408;
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .related-image-wrap {
        width: 100%;
        height: 220px;
        overflow: hidden;
    }

    .related-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .related-card-body {
        padding: 20px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .related-title {
        font-size: 20px;
        font-weight: 700;
        margin-bottom: 10px;
        min-height: 48px;
    }

    .related-desc {
        color: #666;
        line-height: 1.7;
        margin-bottom: 15px;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        min-height: 78px;
    }

    .related-bottom {
        margin-top: auto;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .related-price {
        font-size: 20px;
        font-weight: 700;
        color: #222;
        margin: 0;
    }

    .product-description,
    .tab-description {
        line-height: 1.9;
        color: #555;
        word-break: break-word;
    }

    .quantity input {
        max-width: 40px;
    }

    .empty-related {
        padding: 30px 0;
        color: #777;
    }
</style>

<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Shop Detail</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Pages</a></li>
        <li class="breadcrumb-item active text-white">Shop Detail</li>
    </ol>
</div>
<!-- Single Page Header End -->

<!-- Single Product Start -->
<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <div class="row g-4 mb-5">
            <div class="col-lg-8 col-xl-9">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="border rounded overflow-hidden">
                            <img src="{{ asset('storage/' . $products->main_image) }}"
                                class="img-fluid rounded product-main-image"
                                alt="{{ $products->name }}">
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <h4 class="fw-bold mb-3">{{ $products->name }}</h4>
                        <p class="mb-3">Category: {{ $products->category?->name }}</p>
                        <h5 class="fw-bold mb-3">{{ number_format($products->price, 2) }} $</h5>

                        <div class="d-flex mb-4">
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star text-secondary"></i>
                            <i class="fa fa-star"></i>
                        </div>

                        <div class="product-description">
                            {!! nl2br(e($products->description)) !!}
                        </div>

                        <div class="input-group quantity mb-5 mt-4" style="width: 120px;">
                            <div class="input-group-btn">
                                <button class="btn btn-sm btn-minus rounded-circle bg-light border" type="button">
                                    <i class="fa fa-minus"></i>
                                </button>
                            </div>

                            <input type="text"
                                class="form-control form-control-sm text-center border-0"
                                value="1">

                            <div class="input-group-btn">
                                <button class="btn btn-sm btn-plus rounded-circle bg-light border" type="button">
                                    <i class="fa fa-plus"></i>
                                </button>
                            </div>
                        </div>

                                <form action="{{ route('cart.add', $products->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                        class="btn border border-secondary rounded-pill px-3 text-primary">
                                        <i class="fa fa-shopping-bag me-2 text-primary"></i> Add to cart
                                    </button>
                                </form>
                    </div>

                    <div class="col-lg-12">
                        <nav>
                            <div class="nav nav-tabs mb-3">
                                <button class="nav-link active border-white border-bottom-0"
                                    type="button"
                                    role="tab"
                                    id="nav-about-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#nav-about"
                                    aria-controls="nav-about"
                                    aria-selected="true">
                                    Description
                                </button>

                                <button class="nav-link border-white border-bottom-0"
                                    type="button"
                                    role="tab"
                                    id="nav-mission-tab"
                                    data-bs-toggle="tab"
                                    data-bs-target="#nav-mission"
                                    aria-controls="nav-mission"
                                    aria-selected="false">
                                    Reviews
                                </button>
                            </div>
                        </nav>

                        <div class="tab-content mb-5">
                            <!-- Description -->
                            <div class="tab-pane active" id="nav-about" role="tabpanel" aria-labelledby="nav-about-tab">
                                <div class="tab-description">
                                    {!! nl2br(e($products->description)) !!}
                                </div>
                            </div>

                            <!-- Reviews -->
                            <div class="tab-pane" id="nav-mission" role="tabpanel" aria-labelledby="nav-mission-tab">
                                @forelse ($reviews as $review)
                                    <div class="review-item">
                                        <img src="{{ asset('img/avatar.jpg') }}"
                                            class="img-fluid rounded-circle review-avatar"
                                            alt="avatar">

                                        <div class="review-content">
                                            <p class="mb-2 text-muted" style="font-size: 14px;">
                                                {{ optional($review->created_at)->format('Y-m-d') }}
                                            </p>

                                            <h5 class="mb-2">{{ $review->name }}</h5>

                                            <p class="review-text">{{ $review->content }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="text-muted">No reviews yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <!-- Review Form -->
                    <div class="col-lg-12">
                        <form action="{{ route('reviews.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $products->id }}">

                            <h4 class="mb-5 fw-bold">Leave a Reply</h4>

                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="border-bottom rounded">
                                        <input type="text"
                                            name="name"
                                            class="form-control border-0 me-4"
                                            placeholder="Your Name *"
                                            value="{{ old('name') }}">
                                    </div>
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-lg-6">
                                    <div class="border-bottom rounded">
                                        <input type="email"
                                            name="email"
                                            class="form-control border-0"
                                            placeholder="Your Email *"
                                            value="{{ old('email') }}">
                                    </div>
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-lg-12">
                                    <div class="border-bottom rounded my-4">
                                        <textarea name="content"
                                            class="form-control border-0"
                                            cols="30"
                                            rows="8"
                                            placeholder="Your Review *">{{ old('content') }}</textarea>
                                    </div>
                                    @error('content')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-lg-12">
                                    <button type="submit"
                                        class="btn border border-secondary text-primary rounded-pill px-4 py-3">
                                        Post Comment
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4 col-xl-3">
                <div class="row g-4 fruite">
                    <div class="col-lg-12">
                        <div class="input-group w-100 mx-auto d-flex mb-4">
                            <input type="search"
                                class="form-control p-3"
                                placeholder="keywords"
                                aria-describedby="search-icon-1">
                            <span id="search-icon-1" class="input-group-text p-3">
                                <i class="fa fa-search"></i>
                            </span>
                        </div>

                        <div class="mb-4">
                            <h4>Categories</h4>
                            <ul class="list-unstyled fruite-categorie">
                                @foreach ($categories as $category)
                                    <li>
                                        <div class="d-flex justify-content-between fruite-name">
                                            <a href="{{ route('shop.index', ['category' => $category->id]) }}">
                                                <i class="fas fa-apple-alt me-2"></i>{{ $category->name }}
                                            </a>
                                            <span>({{ $category->products_count ?? 0 }})</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="col-lg-12">
                        <div class="position-relative">
                            <img src="{{ asset('img/banner-fruits.jpg') }}"
                                class="img-fluid w-100 rounded"
                                alt="">
                            <div class="position-absolute"
                                style="top: 50%; right: 10px; transform: translateY(-50%);">
                                <h3 class="text-secondary fw-bold">Fresh <br> Fruits <br> Banner</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related products -->
        <h1 class="fw-bold mb-4">Related products</h1>

        @if ($relatedProducts->count())
            <div class="vesitable">
                <div class="owl-carousel vegetable-carousel">
                    @foreach ($relatedProducts as $product)
                        <div class="px-2">
                            <div class="related-card position-relative">
                                <div class="related-image-wrap">
                                    <img src="{{ asset('storage/' . $product->main_image) }}"
                                        class="related-image"
                                        alt="{{ $product->name }}">
                                </div>

                                <div class="text-white bg-primary px-3 py-1 rounded position-absolute"
                                    style="top: 10px; right: 10px; z-index: 2;">
                                    {{ $product->category?->name ?? 'Category' }}
                                </div>

                                <div class="related-card-body">
                                    <h4 class="related-title">{{ $product->name }}</h4>

                                    <p class="related-desc">
                                        {{ \Illuminate\Support\Str::limit($product->description, 100) }}
                                    </p>

                                    <div class="related-bottom">
                                        <p class="related-price">${{ number_format($product->price, 2) }}</p>

                                        <a href="{{ route('product.show', $product->id) }}"
                                            class="btn border border-secondary rounded-pill px-3 py-2 text-primary">
                                            <i class="fa fa-eye me-2 text-primary"></i> View
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @else
            <p class="empty-related">No related products found.</p>
        @endif

    </div>
</div>
<!-- Single Product End -->
@endsection
