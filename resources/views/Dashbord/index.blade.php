<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mahmoud Reda</title>

    <!-- link file fontAwesome -->

    <link rel="stylesheet" href="fontAwesome/css/all.css" />

    <!-- link File Swiper css -->
    <link rel="stylesheet" href="swiperJs/swiper-bundle.min.css">

    <!-- Link File CSS -->
    <link rel="stylesheet" href="{{ asset('assetsDashboard/css/style.css') }}">

</head>

<body>
    @include('layout.sid_bar')

<div class="contanier">
    <div class="top-sec">
        <h4>لوحة التحكم</h4>
    </div>

    <div class="cont-fulid">
        <div class="boxs">

            <div class="box active">
                <div class="row">
                    <span><span>{{ $counts['all'] }}</span></span>
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>
                <h4>كل الطلبات</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['تم الطلب'] }}</span>
                    <i class="fa-regular fa-calendar-check"></i>
                </div>
                <h4>تم الطلب</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['يتم التجهيز'] }}</span>
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <h4>يتم التجهيز</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['في انتظار الشحن'] }}</span>
                    <i class="fa-solid fa-truck-ramp-box"></i>
                </div>
                <h4>في انتظار الشحن</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['تم الشحن'] }}</span>
                    <i class="fa-solid fa-truck-arrow-right"></i>
                </div>
                <h4>تم الشحن</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['في الطريق اليك'] }}</span>
                    <i class="fa-solid fa-truck-fast"></i>
                </div>
                <h4>في الطريق اليك</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['تم الاستلام'] }}</span>
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <h4>تم الاستلام</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['لا يرد'] }}</span>
                    <i class="fa-solid fa-phone-slash"></i>
                </div>
                <h4>لا يرد</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['تم التأجيل'] }}</span>
                    <i class="fa-solid fa-file-circle-exclamation"></i>
                </div>
                <h4>تم التأجيل</h4>
            </div>

            <div class="box">
                <div class="row">
                    <span>{{ $counts['عنوان خاطيء'] }}</span>
                    <i class="fa-solid fa-map-location-dot"></i>
                </div>
                <h4>عنوان خاطيء</h4>
            </div>

        </div>
    </div>

    <div class="show-desc-order">
        <h4 class="title-order">تفاصيل الطلب</h4>
        <i onclick="closeSec('.show-desc-order')" class="fa-solid fa-circle-xmark"></i>
    </div>

    <table>
        <thead>
            <tr>
                <td class="checkboxtable"><input type="checkbox"></td>
                <td>رقم الطلب</td>
                <td>العميل</td>
                <td>الحالة</td>
                <td>الاجمالي</td>
                <td>تاريخ الاضافة</td>
                <td>تحرير</td>
            </tr>
        </thead>

        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td class="checkboxtable"><input type="checkbox"></td>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->name }}</td>

                    <td>
                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order->id) }}">
                            @csrf

                            <select name="status" onchange="this.form.submit()">
                                <option disabled>اختر الحالة</option>

                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                                        {{ $status }}
                                    </option>
                                @endforeach
                            </select>
                        </form>
                    </td>

                    <td>{{ $order->total }} جنيه</td>
                    <td>{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                    <td>
                        <i onclick="showSec('.show-edit-order');scrltop();" class="fa-solid fa-pen"></i>
                        <i onclick="toggleOrderInfo('order-info-{{ $order->id }}')" class="fa-solid fa-eye"></i>
                    </td>
                </tr>

                <tr id="order-info-{{ $order->id }}" class="show-more-info" style="display:none;">
                    <td colspan="7">
                        <div class="div-moreinf">
                            <div class="more-info-order">
                                <p>العنوان : <span>{{ $order->address }}</span></p>
                                <p>الموبايل : <span>{{ $order->phone }}</span></p>
                                <p>المدينة : <span>{{ $order->city }}</span></p>
                            </div>

                            <table>
                                <thead>
                                    <tr>
                                        <td colspan="2">الطلبات</td>
                                        <td>الكمية</td>
                                        <td>سعر الوحدة</td>
                                        <td>الاجمالي</td>
                                    </tr>
                                </thead>

                                <tbody class="tbdoy-desc">
                                    @forelse ($order->items as $item)
                                        <tr>
                                            <td>
                                                <img src="{{ $item->product && $item->product->main_image
                                                    ? asset('storage/' . $item->product->main_image)
                                                    : asset('img/placeholder.jpg') }}"
                                                    alt="">
                                            </td>

                                            <td>{{ $item->product->name ?? 'منتج محذوف' }}</td>
                                            <td>{{ $item->qty }}</td>
                                            <td>{{ $item->price }} جنيه</td>
                                            <td>{{ $item->total }} جنيه</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5">لا يوجد عناصر داخل هذا الطلب</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script>
    function toggleOrderInfo(id) {
        const row = document.getElementById(id);
        if (row.style.display === 'none' || row.style.display === '') {
            row.style.display = 'table-row';
        } else {
            row.style.display = 'none';
        }
    }
</script>

    <script src="{{ asset('assetsDashboard/js/main.js') }}"></script>
</body>

</html>
