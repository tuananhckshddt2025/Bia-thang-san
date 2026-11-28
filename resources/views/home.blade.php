@extends('layouts.app')

@section('title', 'Đặt sân trực tuyến')

@section('content')

    <section class="hero">
        <h1>ĐẶT SÂN PICKLEBALL & TENNIS</h1>

        <p>
            Chọn sân yêu thích, kiểm tra lịch trống
            và đặt sân trực tuyến.
        </p>

        <a class="btn" href="#booking">
            Đặt sân ngay
        </a>
    </section>

    <div class="grid">

        @foreach($courts as $court)
            <div class="card">
                <h2>{{ $court->name }}</h2>

                <p>
                    {{ ucfirst($court->sport) }}
                </p>

                <p class="price">
                    {{ number_format($court->hourly_rate, 0, ',', '.') }}
                    đ/giờ
                </p>

                <a class="btn" href="#booking">
                    Đặt sân
                </a>
            </div>
        @endforeach

    </div>

    <div class="card">
        <h2>Lịch sân theo ngày</h2>

        <form method="GET" action="{{ route('home') }}">
            <label>Chọn ngày xem lịch</label>

            <input type="date"
                   name="date"
                   value="{{ $date }}"
                   onchange="this.form.submit()">
        </form>

        @include('partials.schedule')
    </div>

    <div class="card" id="booking">
        <h2>Thông tin đặt sân</h2>

        <p>Lịch đặt cần được chủ sân xác nhận.</p>

        @include('partials.booking-form', [
            'isAdmin' => false
        ])
    </div>

@endsection
