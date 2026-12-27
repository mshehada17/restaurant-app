<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.rtl.min.css" integrity="sha384-fFMX5LqaHoT6olm8r/JTe3Dg4+vFEFXrVlhIo8IGs96iA+JhgKLLYwY4y2fHeyMY" crossorigin="anonymous">
    <title>@yield('title','الرئيسية')</title>
</head>
<body>

    <style>
        body{
            text-align: center;
        }

        h1{
            margin-bottom: 20px;
            margin-top: 50px;
        }

        p{
            font-size: 20px;
        }
    </style>

    <nav class="navbar navbar-expand-lg bg-primary shadow" data-bs-theme="dark">
    <div class="container">
        <a class="navbar-brand fw-bold text-warning" href="{{ route('home') }}">🍕 restaurant App</a>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('home')]) href="{{ route('home') }}">الرئيسية</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('about')]) href="{{ route('about') }}">من نحن</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('menu.index')]) href="{{ route('menu.index') }}">قائمة الطعام</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('offers')]) href="{{ route('offers') }}">عروضنا</a>
                </li>
                <li class="nav-item">
                    <a @class(['nav-link', 'active' => request()->routeIs('contact')]) href="{{ route('contact') }}">تواصل معنا</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

        <main>
            @yield('content')
        </main>

        <footer class="container text-center text-muted py-4 mt-4 border-top">
            جميع الحقوق محفوظة © {{ date('Y') }} Restaurant App
        </footer>
</body>
</html>
