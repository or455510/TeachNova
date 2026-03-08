<!DOCTYPE html>
<html lang="en">
<style>
    body {
    background: #f5f7fb;
    direction: rtl;
}

.dashboard-content {
    padding: 30px;
    margin-right: 250px;
}

.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 25px;
    background: #fff;
    padding: 24px;
    border-radius: 18px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
}

.page-header h2 {
    margin: 0 0 8px;
    font-size: 28px;
    color: #1f2937;
}

.page-header p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
}

.add-btn {
    border: none;
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    padding: 12px 20px;
    border-radius: 12px;
    font-size: 15px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: 700;
    transition: 0.3s;
}

.add-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(34, 197, 94, 0.25);
}

.alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 18px;
    border-radius: 14px;
    margin-bottom: 18px;
    font-size: 14px;
}

.alert-success {
    background: #ecfdf3;
    color: #166534;
    border: 1px solid #bbf7d0;
}

.alert-error {
    background: #fef2f2;
    color: #991b1b;
    border: 1px solid #fecaca;
}

.products-card {
    background: #fff;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.06);
}

.card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.card-header h3 {
    margin: 0;
    font-size: 20px;
    color: #111827;
}

.products-count {
    background: #f3f4f6;
    color: #374151;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
}

.table-responsive {
    overflow-x: auto;
}

.products-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}

.products-table thead th {
    background: #f9fafb;
    color: #374151;
    padding: 16px 14px;
    text-align: center;
    font-size: 14px;
    font-weight: 700;
    border-bottom: 1px solid #e5e7eb;
}

.products-table tbody td {
    padding: 16px 14px;
    text-align: center;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    color: #374151;
}

.products-table tbody tr:hover {
    background: #fafafa;
}

.product-image-box {
    width: 64px;
    height: 64px;
    margin: auto;
    border-radius: 14px;
    overflow: hidden;
    background: #f3f4f6;
    display: flex;
    align-items: center;
    justify-content: center;
}

.product-image-box img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-image {
    color: #9ca3af;
    font-size: 22px;
}

.product-name {
    font-weight: 700;
    color: #111827;
}

.product-desc {
    max-width: 220px;
    margin: auto;
    color: #6b7280;
    font-size: 14px;
    line-height: 1.6;
}

.price {
    font-weight: 700;
    font-size: 14px;
}

.current-price {
    color: #16a34a;
}

.old-price {
    color: #9ca3af;
    text-decoration: line-through;
}

.empty-value {
    color: #9ca3af;
}

.category-badge {
    display: inline-block;
    padding: 8px 14px;
    background: #eff6ff;
    color: #1d4ed8;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
}

.delete-btn {
    border: none;
    background: #fee2e2;
    color: #dc2626;
    padding: 10px 14px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 700;
    transition: 0.3s;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.delete-btn:hover {
    background: #fecaca;
}

.empty-state {
    padding: 40px 20px;
    color: #9ca3af;
}

.empty-state i {
    font-size: 38px;
    margin-bottom: 10px;
}

.add-kesm {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    display: none;
    align-items: center;
    justify-content: center;
    z-index: 999;
    padding: 20px;
}

.modal-box {
    background: #fff;
    width: 100%;
    max-width: 750px;
    border-radius: 22px;
    padding: 28px;
    position: relative;
    box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
}

.close-icon {
    position: absolute;
    top: 18px;
    left: 18px;
    font-size: 24px;
    color: #ef4444;
    cursor: pointer;
}

.modal-header {
    margin-bottom: 24px;
}

.modal-header h4 {
    margin: 0 0 8px;
    font-size: 24px;
    color: #111827;
}

.modal-header p {
    margin: 0;
    color: #6b7280;
    font-size: 14px;
}

.upload-box {
    margin-bottom: 22px;
}

.img-area {
    border: 2px dashed #d1d5db;
    border-radius: 16px;
    padding: 30px;
    text-align: center;
    background: #f9fafb;
    margin-bottom: 14px;
}

.img-area .icon {
    font-size: 36px;
    color: #16a34a;
    margin-bottom: 12px;
}

.select-image {
    border: none;
    background: #111827;
    color: #fff;
    padding: 12px 18px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 700;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
}

.full-width {
    grid-column: 1 / -1;
}

.inp label {
    display: block;
    margin-bottom: 8px;
    font-size: 14px;
    color: #374151;
    font-weight: 700;
}

.inp input,
.inp select {
    width: 100%;
    height: 48px;
    border: 1px solid #d1d5db;
    border-radius: 12px;
    padding: 0 14px;
    font-size: 14px;
    background: #fff;
    transition: 0.3s;
}

.inp input:focus,
.inp select:focus {
    border-color: #22c55e;
    outline: none;
    box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.12);
}

.submit-btn {
    width: 100%;
    margin-top: 22px;
    border: none;
    background: linear-gradient(135deg, #16a34a, #22c55e);
    color: #fff;
    height: 52px;
    border-radius: 14px;
    font-size: 16px;
    font-weight: 700;
    cursor: pointer;
    transition: 0.3s;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(34, 197, 94, 0.25);
}

@media (max-width: 992px) {
    .dashboard-content {
        margin-right: 0;
        padding: 20px;
    }

    .page-header {
        flex-direction: column;
        align-items: flex-start;
    }

    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>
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
        <h4>المنتجات</h4>
        <div class="btn-add">
            <span onclick="showSec('.add-kesm')" class="btn">اضافة منتج <i class="fa-solid fa-plus"></i></span>
        </div>
    </div>

    @if(session('success'))
        <div style="margin: 15px 0; padding: 10px; background: #d4edda; color: #155724;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="margin: 15px 0; padding: 10px; background: #f8d7da; color: #721c24;">
            <ul style="margin: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

<table>
    <thead>
        <tr>
            <td class="checkboxtable"><input type="checkbox"></td>
            <td>الصورة</td>
            <td>اسم المنتج</td>
            <td>السعر</td>
            <td>القسم</td>
            <td>حذف</td>
        </tr>
    </thead>

    <tbody>
        @forelse($products as $product)
            <tr>
                <td class="checkboxtable"><input type="checkbox"></td>
                    @php
                        $img = $product->main_image
                            ? asset('storage/' . $product->main_image)
                            : asset('img/vegetable-item-6.jpg');
                    @endphp
                <td>
                    <img
                        src="{{ $img }}"
                        alt="{{ $product->name }}"
                        style="width:60px;height:60px;object-fit:cover;border-radius:8px;">
                </td>

                <td>{{ $product->name }}</td>

                <td>{{ $product->price }} جنيه</td>


                <td>{{ $product->category?->name ?? 'بدون قسم' }}</td>

                <td>
                    <form action="{{ route('admin.products.destroy', $product) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            onclick="return confirm('are you sure you want to delete this product?')"
                            style="border:none;background:none;cursor:pointer;color:#dc3545;font-size:18px;">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">لا توجد منتجات</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>

<div class="add-kesm">
    <i onclick="closeSec('.add-kesm')" class="fa-solid fa-circle-xmark"></i>

    <div class="top-sec">
        <h4>اضافة منتج</h4>
    </div>

    <div class="cont-add">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="container2">
                <input type="file" name="main_image" id="file" accept="image/*" required hidden>

                <div class="img-area" data-img="">
                    <i class='bx bxs-cloud-upload icon'></i>
                    <p>اقصي حجم 2MB</p>
                </div>

                <button type="button" class="select-image">اختر الصورة</button>
            </div>

            <div class="inp-add">
                <div class="all-input">

                    <div class="inp">
                        <label>اسم المنتج</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="inp">
                        <label>وصف المنتج</label>
                        <input type="text" name="description" value="{{ old('description') }}" required>
                    </div>

                    <div class="inp">
                        <label>السعر</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>
                    </div>

                    <div class="inp">
                        <label>السعر قبل الخصم</label>
                        <input type="number" step="0.01" name="old_price" value="{{ old('old_price') }}">
                    </div>

                    <div class="inp">
                        <label>القسم</label>
                        <select name="category_id" required>
                            <option value="">اختر القسم</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id') == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn">
                        اضافة المنتج
                    </button>

                </div>
            </div>
        </form>
    </div>
</div>

    <script src="{{ asset('assetsDashboard/js/main.js') }}"></script>
</body>

</html>
