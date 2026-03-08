{{-- resources/views/cart.blade.php --}}
@extends('layout.app')

@section('content')
    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6">Cart</h1>
        <ol class="breadcrumb justify-content-center mb-0">
            <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Cart</li>
        </ol>
    </div>
    <!-- Single Page Header End -->

    <!-- Cart Page Start -->
    <div class="container-fluid py-5">
        <div class="container py-5">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @php
                // Controller المفروض يبعت: items, subtotal
                $shipping = request()->cookie('shipping', 3.00); // مثال: شحن ثابت متخزن في كوكيز
                $shipping = is_numeric($shipping) ? (float)$shipping : 3.00;
                $total = $subtotal + $shipping;
            @endphp

            @if(empty($items))
                <div class="text-center py-5">
                    <h3 class="mb-3">Your cart is empty</h3>
                    <a href="{{ url('/') }}" class="btn border-secondary rounded-pill px-4 py-3 text-primary">
                        Continue Shopping
                    </a>
                </div>
            @else

                <form action="{{ route('cart.update') }}" method="POST">
                    @csrf

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Products</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Handle</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($items as $item)
                                    @php
                                        $img = $item['image'] ?? null;
                                        $imgSrc = $img ? asset('storage/' . $img) : asset('img/vegetable-item-3.png');
                                    @endphp

                                    <tr>
                                        <th scope="row">
                                            <div class="d-flex align-items-center">
                                                <img src="{{ $imgSrc }}"
                                                     class="img-fluid me-5 rounded-circle"
                                                     style="width: 80px; height: 80px;"
                                                     alt="">
                                            </div>
                                        </th>

                                        <td>
                                            <p class="mb-0 mt-4">
                                                <a class="text-dark text-decoration-none"
                                                   href="{{ route('product.show', $item['id']) }}">
                                                    {{ $item['name'] }}
                                                </a>
                                            </p>
                                        </td>

                                        <td>
                                            <p class="mb-0 mt-4">{{ number_format($item['price'], 2) }} $</p>
                                        </td>

                                        <td>
                                            <div class="input-group quantity mt-4" style="width: 130px;">
                                                <div class="input-group-btn">
                                                    <button type="button"
                                                            class="btn btn-sm btn-minus rounded-circle bg-light border js-minus"
                                                            data-id="{{ $item['id'] }}">
                                                        <i class="fa fa-minus"></i>
                                                    </button>
                                                </div>

                                                <input type="text"
                                                       class="form-control form-control-sm text-center border-0 js-qty"
                                                       name="qty[{{ $item['id'] }}]"
                                                       value="{{ $item['qty'] }}"
                                                       data-id="{{ $item['id'] }}">

                                                <div class="input-group-btn">
                                                    <button type="button"
                                                            class="btn btn-sm btn-plus rounded-circle bg-light border js-plus"
                                                            data-id="{{ $item['id'] }}">
                                                        <i class="fa fa-plus"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </td>

                                        <td>
                                            <p class="mb-0 mt-4">
                                                {{ number_format($item['line_total'], 2) }} $
                                            </p>
                                        </td>

                                        <td>
                                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                                @csrf
                                                <button class="btn btn-md rounded-circle bg-light border mt-4" type="submit">
                                                    <i class="fa fa-times text-danger"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex flex-wrap gap-3 mt-4">
                        <button class="btn border-secondary rounded-pill px-4 py-3 text-primary" type="submit">
                            Update Cart
                        </button>

                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button class="btn border-danger rounded-pill px-4 py-3 text-danger" type="submit">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                </form>

                {{-- Coupon (اختياري) --}}
                {{-- <form action="{{ route('coupon.apply') }}" method="POST" class="mt-5">
                    @csrf
                    <input type="text" name="code"
                           class="border-0 border-bottom rounded me-3 py-3 mb-4"
                           placeholder="Coupon Code">
                    <button class="btn border-secondary rounded-pill px-4 py-3 text-primary" type="submit">
                        Apply Coupon
                    </button>
                </form> --}}

                <div class="row g-4 justify-content-end">
                    <div class="col-8"></div>

                    <div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
                        <div class="bg-light rounded">
                            <div class="p-4">
                                <h1 class="display-6 mb-4">Cart <span class="fw-normal">Total</span></h1>

                                <div class="d-flex justify-content-between mb-4">
                                    <h5 class="mb-0 me-4">Subtotal:</h5>
                                    <p class="mb-0">${{ number_format($subtotal, 2) }}</p>
                                </div>

                                <div class="d-flex justify-content-between">
                                    <h5 class="mb-0 me-4">Shipping</h5>
                                    <div>
                                        <p class="mb-0">Flat rate: ${{ number_format($shipping, 2) }}</p>
                                    </div>
                                </div>

                                <p class="mb-0 text-end">Shipping address at checkout.</p>
                            </div>

                            <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
                                <h5 class="mb-0 ps-4 me-4">Total</h5>
                                <p class="mb-0 pe-4">${{ number_format($total, 2) }}</p>
                            </div>

                            <a href="{{ route('chackout.index') }}"
                               class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase mb-4 ms-4">
                                Proceed Checkout
                            </a>
                        </div>
                    </div>
                </div>

            @endif

        </div>
    </div>
    <!-- Cart Page End -->

    {{-- JS للـ + و - بدون ما تبقى روابط وتبوّظ الفورم --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            function clamp(v) {
                v = parseInt(v || '1', 10);
                if (isNaN(v) || v < 1) v = 1;
                return v;
            }

            document.querySelectorAll('.js-plus').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    const input = document.querySelector(`.js-qty[data-id="${id}"]`);
                    input.value = clamp(input.value) + 1;
                });
            });

            document.querySelectorAll('.js-minus').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = btn.dataset.id;
                    const input = document.querySelector(`.js-qty[data-id="${id}"]`);
                    input.value = Math.max(1, clamp(input.value) - 1);
                });
            });
        });
    </script>
@endsection
