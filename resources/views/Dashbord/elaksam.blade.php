<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechNova Admin - Categories</title>

    <!-- link file fontAwesome -->

    <link rel="stylesheet" href="fontAwesome/css/all.css" />

    <!-- link File Swiper css -->
    <link rel="stylesheet" href="swiperJs/swiper-bundle.min.css">

    <!-- Link File CSS -->
    <link rel="stylesheet" href="{{ asset('assetsDashboard/css/style.css') }}">

</head>

<body>
    @include('layout.sid_bar')

<div class="notfcation">
    <span>
        <i onclick="showSecTogle('.drobdwon')" id="bell-btn" class="fa-solid fa-bell"></i>
    </span>
    <ul class="drobdwon">
        <li>تم الالغاء <span>3</span></li>
        <li>تم الارجاع <span>2</span></li>
    </ul>
</div>

<div class="contanier">

    <div class="top-sec">
        <h4>الأقسام</h4>

        <button onclick="document.querySelector('.add-kesm').style.display='block'" class="btn">
            اضافة قسم <i class="fa-solid fa-plus"></i>
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success" style="margin: 15px 0;">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger" style="margin: 15px 0;">
            <ul style="margin:0; padding-right:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <td>#</td>
                <td>اسم القسم</td>
                <td>تحرير</td>
            </tr>
        </thead>

        <tbody>
            @forelse ($categories as $cat)
                <tr>
                    <td>{{ $cat->id }}</td>

                    <td>{{ $cat->name }}</td>

                    <td>
                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit" style="background:none;border:none;cursor:pointer;">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">لا توجد أقسام حالياً</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

<div class="add-kesm" style="display:none;">

    <i onclick="closeSec('.add-kesm')" class="fa-solid fa-circle-xmark"></i>

    <div class="top-sec">
        <h4>اضافة قسم</h4>
    </div>

    <div class="cont-add">
        <form method="POST" action="{{ route('admin.categories.store') }}">
            @csrf

            <div class="inp-add">
                <div class="all-input">
                    <div class="inp">
                        <label for="">اسم القسم</label>

                        <input type="text" name="name" placeholder="اسم القسم" value="{{ old('name') }}">
                    </div>

                    <button type="submit" class="btn">اضافة القسم</button>
                </div>
            </div>
        </form>
    </div>
</div>

    <script src="{{ asset('assetsDashboard/js/main.js') }}"></script>
</body>

</html>
