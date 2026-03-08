@extends('layout.app')

@section('content')

<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Checkout</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="#">Pages</a></li>
        <li class="breadcrumb-item active text-white">Checkout</li>
    </ol>
</div>
<!-- Single Page Header End -->

<!-- Checkout Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5">
        <h1 class="mb-4">Billing details</h1>

        <form action="{{ route('chackout.placeOrder') }}" method="POST">
            @csrf

            <div class="row g-5">
                <!-- Left: Billing -->
                <div class="col-md-12 col-lg-6 col-xl-7">

                    <div class="row">
                        <div class="col-md-12 col-lg-6">
                            <div class="form-item w-100">
                                <label class="form-label my-3">First Name<sup>*</sup></label>
                                <input name="first_name" type="text" class="form-control" value="{{ old('first_name') }}">
                                @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
                            </div>
                        </div>


                    </div>

                    <div class="form-item">
                        <label class="form-label my-3">Address <sup>*</sup></label>
                        <input name="address" type="text" class="form-control" placeholder="House Number Street Name" value="{{ old('address') }}">
                        @error('address') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-item">
                        <label class="form-label my-3">Town/City<sup>*</sup></label>
                        <input name="city" type="text" class="form-control" value="{{ old('city') }}">
                        @error('city') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>


                    <div class="form-item">
                        <label class="form-label my-3">Mobile<sup>*</sup></label>
                        <input name="phone" type="tel" class="form-control" value="{{ old('phone') }}">
                        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

{{--
                    <div class="form-item">
                        <textarea name="notes" class="form-control" spellcheck="false" cols="30" rows="8"
                            placeholder="Order Notes (Optional)">{{ old('notes') }}</textarea>
                    </div> --}}
                     <!-- Payment -->
                    @php
                        $pay = old('payment_method', 'cod');
                    @endphp

                    <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-3">
                        <div class="col-12">
                            <div class="form-check text-start my-3">
                                <input class="form-check-input bg-primary border-0" type="radio" id="pay-bank"
                                       name="payment_method" value="bank" {{ $pay=='bank'?'checked':'' }}>
                                <label class="form-check-label" for="pay-bank">Direct Bank Transfer</label>
                            </div>
                            <p class="text-start text-dark">
                                Use your Order ID as the payment reference.
                            </p>
                        </div>
                    </div>

                    <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-3">
                        <div class="col-12">
                            <div class="form-check text-start my-3">
                                <input class="form-check-input bg-primary border-0" type="radio" id="pay-check"
                                       name="payment_method" value="check" {{ $pay=='check'?'checked':'' }}>
                                <label class="form-check-label" for="pay-check">Check Payments</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-3">
                        <div class="col-12">
                            <div class="form-check text-start my-3">
                                <input class="form-check-input bg-primary border-0" type="radio" id="pay-cod"
                                       name="payment_method" value="cod" {{ $pay=='cod'?'checked':'' }}>
                                <label class="form-check-label" for="pay-cod">Cash On Delivery</label>
                            </div>
                        </div>
                    </div>

                    <div class="row g-4 text-center align-items-center justify-content-center border-bottom py-3">
                        <div class="col-12">
                            <div class="form-check text-start my-3">
                                <input class="form-check-input bg-primary border-0" type="radio" id="pay-paypal"
                                       name="payment_method" value="paypal" {{ $pay=='paypal'?'checked':'' }}>
                                <label class="form-check-label" for="pay-paypal">Paypal</label>
                            </div>
                        </div>
                    </div>

                    @error('payment_method') <small class="text-danger">{{ $message }}</small> @enderror

                    <div class="row g-4 text-center align-items-center justify-content-center pt-4">
                        <button type="submit"
                                class="btn border-secondary py-3 px-4 text-uppercase w-100 text-primary">
                            Place Order
                        </button>
                    </div>

                </div>

                <!-- Right: Summary -->
                <div class="col-md-12 col-lg-6 col-xl-5">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">Products</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Price</th>
                                    <th scope="col">Quantity</th>
                                    <th scope="col">Total</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($items as $item)
                                    @php $line = $item['price'] * $item['qty']; @endphp
                                    <tr>
                                        <th scope="row">
                                            <div class="d-flex align-items-center mt-2">
                                                <img
                                                    src="{{ $item['image'] ? asset('storage/'.$item['image']) : asset('img/vegetable-item-3.png') }}"
                                                    class="img-fluid rounded-circle"
                                                    style="width: 90px; height: 90px;"
                                                    alt="">
                                            </div>
                                        </th>
                                        <td class="py-5">{{ $item['name'] }}</td>
                                        <td class="py-5">${{ number_format($item['price'], 2) }}</td>
                                        <td class="py-5">{{ $item['qty'] }}</td>
                                        <td class="py-5">${{ number_format($line, 2) }}</td>
                                    </tr>
                                @endforeach

                                <tr>
                                    <th scope="row"></th>
                                    <td class="py-5"></td>
                                    <td class="py-5"></td>
                                    <td class="py-5">
                                        <p class="mb-0 text-dark py-3">Subtotal</p>
                                    </td>
                                    <td class="py-5">
                                        <div class="py-3 border-bottom border-top">
                                            <p class="mb-0 text-dark">${{ number_format($subtotal, 2) }}</p>
                                        </div>
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row"></th>
                                    <td class="py-5">
                                        <p class="mb-0 text-dark py-4">Shipping</p>
                                    </td>
                                    <td colspan="3" class="py-5">

                                        @php
                                            $shipVal = old('shipping', (string)$shipping);
                                        @endphp

                                        <div class="form-check text-start">
                                            <input class="form-check-input bg-primary border-0"
                                                   type="radio"
                                                   id="Shipping-1"
                                                   name="shipping"
                                                   value="0"
                                                   {{ $shipVal == '0' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="Shipping-1">Free Shipping ($0)</label>
                                        </div>

                                        <div class="form-check text-start">
                                            <input class="form-check-input bg-primary border-0"
                                                   type="radio"
                                                   id="Shipping-2"
                                                   name="shipping"
                                                   value="15"
                                                   {{ $shipVal == '15' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="Shipping-2">Flat rate: $15.00</label>
                                        </div>

                                        <div class="form-check text-start">
                                            <input class="form-check-input bg-primary border-0"
                                                   type="radio"
                                                   id="Shipping-3"
                                                   name="shipping"
                                                   value="8"
                                                   {{ $shipVal == '8' ? 'checked' : '' }}>
                                            <label class="form-check-label" for="Shipping-3">Local Pickup: $8.00</label>
                                        </div>

                                        @error('shipping') <small class="text-danger">{{ $message }}</small> @enderror
                                    </td>
                                </tr>

                                <tr>
                                    <th scope="row"></th>
                                    <td class="py-5">
                                        <p class="mb-0 text-dark text-uppercase py-3">TOTAL</p>
                                    </td>
                                    <td class="py-5"></td>
                                    <td class="py-5"></td>
                                    <td class="py-5">
                                        <div class="py-3 border-bottom border-top">
                                            <p class="mb-0 text-dark" id="totalText">
                                                ${{ number_format($total, 2) }}
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>


                </div>
            </div>
        </form>

    </div>
</div>
<!-- Checkout Page End -->

<script>
    // Update total on shipping change (front only)
    document.addEventListener('DOMContentLoaded', function () {
        const subtotal = {{ (float)$subtotal }};
        const totalText = document.getElementById('totalText');

        document.querySelectorAll('input[name="shipping"]').forEach(r => {
            r.addEventListener('change', function(){
                const shipping = parseFloat(this.value || 0);
                const total = subtotal + shipping;
                totalText.textContent = '$' + total.toFixed(2);
            });
        });
    });
</script>

@endsection
