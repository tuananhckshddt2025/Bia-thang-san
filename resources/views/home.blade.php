@extends('layouts.app')

@section('title', 'Đặt sân Pickleball & Tennis')

@section('content')

    <!-- ================= BANNER ================= -->

    <section class="hero">

        <div class="hero-content">

        <span class="eyebrow">
            WELCOME TO BIA THẮNG SÂN
        </span>

            <h1>
                ĐAM MÊ THỂ THAO.
                <br>
                <span>KẾT NỐI MỖI NGÀY.</span>
            </h1>

            <p>
                Trải nghiệm Pickleball & Tennis.
                Kiểm tra lịch sân và đặt sân trực tuyến
                nhanh chóng, thuận tiện.
            </p>

            <div class="hero-actions">

                <a href="#booking" class="btn btn-gold">
                    Đặt sân ngay →
                </a>

                <a href="#schedule" class="btn btn-outline">
                    Xem lịch sân
                </a>

            </div>

        </div>

    </section>

    <!-- ================= THÔNG TIN ================= -->

    <section class="stats-bar">

        <div class="stat-item">

            <strong>{{ $courts->count() }}</strong>

            <span>Sân thể thao</span>

        </div>

        <div class="stat-item">

            <strong>
                {{ sprintf('%02d', config('court.open_hour')) }}:00
                -
                {{ sprintf('%02d', config('court.close_hour')) }}:00
            </strong>

            <span>Giờ hoạt động</span>

        </div>

        <div class="stat-item">

            <strong>24/7</strong>

            <span>Đặt sân trực tuyến</span>

        </div>

    </section>

    <!-- ================= DANH SÁCH SÂN ================= -->

    <section id="courts" class="section-block">

        <div class="section-heading">

        <span class="eyebrow">
            OUR COURTS
        </span>

            <h2>KHÁM PHÁ HỆ THỐNG SÂN</h2>

            <p>
                Lựa chọn sân phù hợp với nhu cầu của bạn.
            </p>

        </div>

        @php

            $courtImages = [
                1 => 'images/courts/pickleball-01.jpg',
                2 => 'images/courts/pickleball-02.jpg',
                3 => 'images/courts/tennis-01.jpg'
            ];

        @endphp

        <div class="grid courts-grid">

            @foreach($courts as $court)

                <article class="court-card">

                    <div class="court-image">

                        <img
                            src="{{ asset($courtImages[$court->id]
                            ?? 'images/banner.jpg') }}"
                            alt="{{ $court->name }}"
                            loading="lazy">

                        <span class="sport-badge">
                        {{ strtoupper($court->sport) }}
                    </span>

                        <span class="court-number">
                        SÂN {{ sprintf('%02d', $court->id) }}
                    </span>

                    </div>

                    <div class="court-content">

                        <h3>{{ $court->name }}</h3>

                        <p class="court-description">

                            @if($court->sport === 'pickleball')

                                Lựa chọn cho những trận đấu
                                Pickleball cùng bạn bè.

                            @else

                                Tận hưởng những trận Tennis
                                và rèn luyện sức khỏe mỗi ngày.

                            @endif

                        </p>

                        <div class="court-price">

                            <strong>
                                {{ number_format(
                                    $court->hourly_rate,
                                    0,
                                    ',',
                                    '.'
                                ) }} đ
                            </strong>

                            <span>/ giờ</span>

                        </div>

                        <a href="#booking"
                           class="btn court-book-btn"
                           data-court-id="{{ $court->id }}">

                            Đặt sân này →

                        </a>

                    </div>

                </article>

            @endforeach

        </div>

    </section>

    <!-- ================= LỊCH SÂN ================= -->

    <section class="section-block" id="schedule">

        <div class="section-heading">

        <span class="eyebrow">
            COURT AVAILABILITY
        </span>

            <h2>KIỂM TRA LỊCH SÂN</h2>

            <p>
                Chọn ngày để xem các khung giờ còn trống.
            </p>

        </div>

        <div class="card schedule-card">

            <form method="GET"
                  action="{{ route('home') }}#schedule"
                  class="date-filter">

                <div>

                    <label for="schedule-date">
                        Ngày xem lịch
                    </label>

                    <input type="date"
                           id="schedule-date"
                           name="date"
                           value="{{ $date }}"
                           onchange="this.form.submit()">

                </div>

            </form>

            <div class="schedule-legend">

            <span class="legend free">
                Còn trống
            </span>

                <span class="legend pending">
                Chờ xác nhận
            </span>

                <span class="legend confirmed">
                Đã đặt
            </span>

                <span class="legend blocked">
                Khóa sân
            </span>

            </div>

            @include('partials.schedule')

        </div>

    </section>

    <!-- ================= FORM ĐẶT SÂN ================= -->

    <section class="section-block" id="booking">

        <div class="section-heading">

        <span class="eyebrow">
            BOOK YOUR COURT
        </span>

            <h2>ĐẶT SÂN TRỰC TUYẾN</h2>

            <p>
                Điền thông tin bên dưới để gửi yêu cầu đặt sân.
            </p>

        </div>

        <div class="booking-layout">

            <aside class="booking-info">

                <img src="{{ asset('images/logo.png') }}"
                     alt="Bia Thắng Sân">

                <h2>Sẵn sàng ra sân?</h2>

                <p>
                    Chỉ với vài thao tác đơn giản,
                    bạn có thể gửi yêu cầu đặt sân.
                </p>

                <div class="booking-step">
                    <span>01</span>
                    Chọn sân yêu thích
                </div>

                <div class="booking-step">
                    <span>02</span>
                    Chọn ngày và giờ chơi
                </div>

                <div class="booking-step">
                    <span>03</span>
                    Điền thông tin liên hệ
                </div>

                <div class="booking-step">
                    <span>04</span>
                    Chờ chủ sân xác nhận
                </div>

            </aside>

            <div class="card booking-card">

                <h2>Thông tin đặt sân</h2>

                @include('partials.booking-form', [
                    'isAdmin' => false
                ])

            </div>

        </div>

    </section>

    <!-- ================= NGUỒN ẢNH MẪU ================= -->

    <details class="image-credits">

        <summary>Nguồn hình ảnh minh họa</summary>

        <p>

            Pickleball 01 và banner:
            <a href="https://commons.wikimedia.org/wiki/File:Outdoor_pickleball_courts.jpg">
                Wikideas1
            </a>
            – CC0.

        </p>

        <p>

            Pickleball 02:
            <a href="https://commons.wikimedia.org/wiki/File:Outdoor_blue_pickleball_court_brown_nets4.jpg">
                Valenzuela400
            </a>
            – CC BY-SA 4.0.

        </p>

        <p>

            Tennis 01:
            <a href="https://commons.wikimedia.org/wiki/File:Fenced_tennis_courts.jpg">
                Corn cheese
            </a>
            – CC BY-SA 4.0.

        </p>

        <p>
            Ảnh được hiển thị cắt khung bằng CSS.

            <a href="https://creativecommons.org/licenses/by-sa/4.0/">
                Xem giấy phép CC BY-SA 4.0
            </a>
        </p>

    </details>

    <!-- ================= JAVASCRIPT ================= -->

    <script>

        document.querySelectorAll('.court-book-btn')
            .forEach(button => {

                button.addEventListener('click', function () {

                    const courtId = this.dataset.courtId;

                    const courtSelect =
                        document.getElementById('court_id');

                    if (courtSelect) {

                        courtSelect.value = courtId;

                        courtSelect.dispatchEvent(
                            new Event('change', {
                                bubbles: true
                            })
                        );

                    }

                });

            });

    </script>

@endsection
