
<!DOCTYPE html>
<html lang="vi">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Quản trị') | Bia Thắng Sân
    </title>

    <link rel="icon"
          type="image/png"
          href="{{ asset('images/logo.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <!-- CSS chung của website -->

    <link rel="stylesheet"
          href="{{ asset('css/style.css') }}">

    <!-- CSS riêng của Admin -->

    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">

</head>

<body class="admin-body">

<!-- ================= SIDEBAR ================= -->

<aside class="admin-sidebar" id="admin-sidebar">

    <a href="{{ route('admin.dashboard') }}"
       class="sidebar-brand">

        <img src="{{ asset('images/logo.png') }}"
             alt="Logo Bia Thắng Sân">

        <div>
            <strong>BIA THẮNG SÂN</strong>
            <small>ADMIN MANAGEMENT</small>
        </div>

    </a>

    <div class="sidebar-label">
        QUẢN LÝ HOẠT ĐỘNG
    </div>

    <nav class="sidebar-menu">

        <a href="#overview" class="active">
            <span class="menu-icon">▦</span>
            Tổng quan
        </a>

        <a href="#schedule">
            <span class="menu-icon">▤</span>
            Lịch đặt sân
        </a>

        <a href="#create-booking">
            <span class="menu-icon">＋</span>
            Thêm lịch đặt
        </a>

        <a href="#customers">
            <span class="menu-icon">♙</span>
            Khách đặt sân
        </a>

        <a href="#revenue">
            <span class="menu-icon">₫</span>
            Doanh thu
        </a>

        <a href="#court-settings">
            <span class="menu-icon">⚙</span>
            Cài đặt sân
        </a>

    </nav>

    <div class="sidebar-label">
        HỆ THỐNG
    </div>

    <nav class="sidebar-menu">

        <a href="{{ route('home') }}">
            <span class="menu-icon">↗</span>
            Xem website
        </a>

        <form method="POST"
              action="{{ route('logout') }}">

            @csrf

            <button type="submit"
                    class="sidebar-logout">

                <span class="menu-icon">⇥</span>
                Đăng xuất

            </button>

        </form>

    </nav>

    <div class="sidebar-bottom">

        <span class="online-dot"></span>

        Hệ thống quản lý sân

        <small>Phiên bản 3.0</small>

    </div>

</aside>

<div class="sidebar-overlay"
     id="sidebar-overlay"></div>

<!-- ================= MAIN ================= -->

<div class="admin-main">

    <header class="admin-topbar">

        <div class="topbar-left">

            <button type="button"
                    id="menu-toggle"
                    class="menu-toggle"
                    aria-label="Mở menu quản trị"
                    aria-controls="admin-sidebar"
                    aria-expanded="false">

                ☰

            </button>

            <div>
                <strong>Quản trị hệ thống</strong>
                <small>Tennis & Pickleball</small>
            </div>

        </div>

        <div class="admin-profile">

            <div class="admin-avatar">
                {{ mb_strtoupper(
                    mb_substr(auth()->user()->name, 0, 1)
                ) }}
            </div>

            <div>
                <strong>{{ auth()->user()->name }}</strong>
                <small>Quản trị viên</small>
            </div>

        </div>

    </header>

    <main class="admin-content">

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

    <footer class="admin-footer">

        © {{ date('Y') }} Bia Thắng Sân
        — Hệ thống quản lý đặt sân.

    </footer>

</div>

<!-- ================= JAVASCRIPT ================= -->

<script>

    const menuToggle =
        document.getElementById('menu-toggle');

    const sidebar =
        document.getElementById('admin-sidebar');

    const overlay =
        document.getElementById('sidebar-overlay');

    function setMenu(open) {

        sidebar.classList.toggle('show', open);

        overlay.classList.toggle('show', open);

        menuToggle.setAttribute(
            'aria-expanded',
            String(open)
        );
    }

    menuToggle.addEventListener('click', function () {

        setMenu(!sidebar.classList.contains('show'));

    });

    overlay.addEventListener('click', function () {

        setMenu(false);

    });

    const sectionLinks = document.querySelectorAll(
        '.sidebar-menu a[href^="#"]'
    );

    function highlightMenu() {

        const hash = window.location.hash || '#overview';

        sectionLinks.forEach(link => {

            link.classList.toggle(
                'active',
                link.getAttribute('href') === hash
            );

        });
    }

    sectionLinks.forEach(link => {

        link.addEventListener('click', function () {

            setMenu(false);

        });

    });

    window.addEventListener(
        'hashchange',
        highlightMenu
    );

    document.addEventListener('keydown', function (event) {

        if (event.key === 'Escape') {
            setMenu(false);
        }

    });

    highlightMenu();


    // Đặt lại Sidebar khi thay đổi kích thước màn hình

    window.matchMedia('(min-width: 1101px)')
        .addEventListener('change', function (event) {

            if (event.matches) {
                setMenu(false);
            }

        });

    // Trả tiêu điểm về nút menu khi nhấn ESC

    document.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            window.innerWidth <= 1100
        ) {
            menuToggle.focus();
        }

    });

</script>

@yield('scripts')

</body>

</html>
