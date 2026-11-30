<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Trang chủ') | Bia Thắng Sân
    </title>

    <!-- Logo trên tab trình duyệt -->

    <link rel="icon"
          type="image/png"
          href="{{ asset('images/logo.png') }}">

    <!-- Font chữ -->

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- File CSS -->

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

</head>

<body>

<header class="navbar">

    <!-- Logo và tên thương hiệu -->

    <a class="brand" href="{{ route('home') }}">

        <img src="{{ asset('images/logo.png') }}"
             alt="Logo Bia Thắng Sân"
             class="brand-logo">

        <div class="brand-text">

            <strong>BIA THẮNG SÂN</strong>

            <span>TENNIS & PICKLEBALL</span>

        </div>

    </a>


    <!-- Nút menu trên điện thoại -->

    <button type="button"
            class="mobile-menu-toggle"
            id="mobile-menu-toggle"
            aria-label="Mở menu"
            aria-controls="mobile-navigation"
            aria-expanded="false">

        <span></span>
        <span></span>
        <span></span>

    </button>

    <!-- Menu điều hướng -->

    <nav class="nav-links" id="mobile-navigation">

        <a href="{{ route('home') }}">
            Trang chủ
        </a>

        <a href="{{ route('home') }}#courts">
            Hệ thống sân
        </a>

        <a href="{{ route('home') }}#schedule">
            Lịch sân
        </a>

        @auth

            <a href="{{ route('admin.dashboard') }}">
                Quản trị
            </a>

            <form method="POST"
                  action="{{ route('logout') }}">

                @csrf

                <button class="logout-btn"
                        type="submit">
                    Đăng xuất
                </button>

            </form>

        @else

            <a href="{{ route('login') }}">
                Quản trị
            </a>

        @endauth

        <a class="btn btn-gold"
           href="{{ route('home') }}#booking">

            Đặt sân ngay

        </a>

    </nav>

</header>

<!-- Nội dung chính -->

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

<!-- Chân trang -->

<footer class="site-footer">

    <img src="{{ asset('images/logo.png') }}"
         alt="Bia Thắng Sân"
         class="footer-logo">

    <h2>BIA THẮNG SÂN</h2>

    <p>Tennis & Pickleball</p>

    <p>Thể thao - Xả hơi - Kết nối</p>

    <div class="footer-links">

        <a href="{{ route('home') }}">
            Trang chủ
        </a>

        <a href="{{ route('home') }}#schedule">
            Lịch sân
        </a>

        <a href="{{ route('home') }}#booking">
            Đặt sân
        </a>

    </div>

    <hr>

    <small>
        © {{ date('Y') }} Bia Thắng Sân.
        All rights reserved.
    </small>

</footer>


<script>

    const mobileToggle =
        document.getElementById('mobile-menu-toggle');

    const mobileNav =
        document.getElementById('mobile-navigation');

    function setMobileMenu(open) {

        mobileNav.classList.toggle('is-open', open);

        mobileToggle.classList.toggle('is-active', open);

        mobileToggle.setAttribute(
            'aria-expanded',
            String(open)
        );

        mobileToggle.setAttribute(
            'aria-label',
            open ? 'Đóng menu' : 'Mở menu'
        );
    }

    mobileToggle.addEventListener('click', function () {

        setMobileMenu(
            !mobileNav.classList.contains('is-open')
        );

    });

    // Đóng menu khi chọn một chức năng

    mobileNav.querySelectorAll('a').forEach(link => {

        link.addEventListener('click', function () {

            setMobileMenu(false);

        });

    });

    // Đóng menu khi nhấn ra bên ngoài

    document.addEventListener('click', function (event) {

        if (
            !mobileNav.contains(event.target) &&
            !mobileToggle.contains(event.target)
        ) {
            setMobileMenu(false);
        }

    });

    // Đóng menu khi nhấn ESC

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            mobileNav.classList.contains('is-open')
        ) {
            setMobileMenu(false);
            mobileToggle.focus();
        }

    });

    // Đặt lại menu khi chuyển sang màn hình máy tính

    window.matchMedia('(min-width: 1101px)')
        .addEventListener('change', function (event) {

            if (event.matches) {
                setMobileMenu(false);
            }

        });

</script>

</body>

</html>
