<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Bia Thắng Sân')</title>

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">
</head>
<body>

<header class="navbar">
    <a class="brand" href="{{ route('home') }}">
        BIA THẮNG SÂN
    </a>

    <nav>
        <a href="{{ route('home') }}">Đặt sân</a>

        @auth
            <a href="{{ route('admin.dashboard') }}">
                Quản trị
            </a>

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf
                <button>Đăng xuất</button>
            </form>
        @else
            <a href="{{ route('login') }}">
                Quản trị
            </a>
        @endauth
    </nav>
</header>

<main class="container">

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @yield('content')

</main>

<footer>
    Bia Thắng Sân – Hệ thống đặt sân trực tuyến
</footer>

</body>
</html>
