<!DOCTYPE html>
<html lang="ur" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>Tailor Management</title>

    {{-- <!-- Bootstrap CSS -->
<link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">

<!-- Your Custom CSS -->
<link href="{{ asset('css/style.css') }}" rel="stylesheet">

<!-- Bootstrap JS -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script> --}}


    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Urdu Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Noto+Nastaliq+Urdu&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Noto Nastaliq Urdu', serif;
            background: url("https://www.transparenttextures.com/patterns/fabric-of-squares.png");
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        .navbar {
            background: linear-gradient(90deg, #343a40, #495057);
        }
        .navbar-brand {
            color: #fff !important;
            font-size: 28px;
        }
        .search-box input {
            border-radius: 25px;
            padding: 10px 20px;
        }
        .btn-custom {
            border-radius: 20px;
        }



    </style>
</head>
<body>
    <nav class="navbar navbar-dark">
        <div class="container">

            <a class="navbar-brand" href="{{ route('measurements.index') }}">
                <i class="bi bi-scissors"></i> درزی مینجمنٹ سسٹم
            </a>
            <a class="navbar-brand" href="{{ route('show_all') }}">
               <span class="text text-light fs-2 fst-italic">تمام ریکارڈز</span>
            </a>
            <a class="navbar-brand" href="{{ route('measurements.index') }}">
               <span class="text text-light fs-2 fst-italic"> فہیم ٹیلر</span>
            </a>
            <a class="navbar-brand" href="{{ route('logout') }}">
               <span class="text text-light fs-2 fst-italic">  لاگ آؤٹ</span>
            </a>


        </div>
    </nav>

    <div class="container mt-4">
        @yield('content')
    </div>
</body>
</html>
