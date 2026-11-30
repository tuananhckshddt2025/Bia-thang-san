@extends('layouts.admin')

@section('title', 'Tổng quan quản lý')

@section('content')

    <!-- ================= TỔNG QUAN ================= -->

    <section id="overview" class="admin-section">

        <div class="page-heading">

            <div>

            <span class="admin-eyebrow">
                BIA THẮNG SÂN / DASHBOARD
            </span>

                <h1>Tổng quan hoạt động</h1>

                <p>Theo dõi và quản lý hệ thống sân thể thao.</p>

            </div>

            <a href="#create-booking"
               class="admin-btn gold">

                + Thêm lịch đặt sân

            </a>

        </div>

        <!-- Bộ chọn ngày -->

        <div class="admin-card date-toolbar">

            <a class="admin-btn light"
               href="{{ route('admin.dashboard', [
               'date' => $previousDate
           ]) }}">

                ‹ Ngày trước

            </a>

            <form method="GET"
                  action="{{ route('admin.dashboard') }}">

                <input type="date"
                       aria-label="Ngày quản lý"
                       name="date"
                       value="{{ $date }}"
                       required
                       onchange="this.form.submit()">

            </form>

            <a class="admin-btn light"
               href="{{ route('admin.dashboard', [
               'date' => $nextDate
           ]) }}">

                Ngày sau ›

            </a>

            <a class="admin-btn primary"
               href="{{ route('admin.dashboard') }}">

                Hôm nay

            </a>

        </div>

        <!-- Các thẻ thống kê -->

        <div class="admin-stats">

            <article class="metric-card blue">

                <div class="metric-icon">▤</div>

                <span>Lịch đặt trong ngày</span>

                <strong>{{ $totalBookings }}</strong>

                <small>
                    {{ $confirmedBookings }} lịch đã xác nhận
                </small>

            </article>

            <article class="metric-card orange">

                <div class="metric-icon">◷</div>

                <span>Chờ xác nhận</span>

                <strong>{{ $pendingBookings }}</strong>

                <small>
                    {{ $cancelledBookings }} lịch đã hủy
                </small>

            </article>

            <article class="metric-card green">

                <div class="metric-icon">₫</div>

                <span>Thực thu trong ngày</span>

                <strong>
                    {{ number_format($dailyRevenue, 0, ',', '.') }} đ
                </strong>

                <small>
                    Ngày {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
                </small>

            </article>

            <article class="metric-card purple">

                <div class="metric-icon">↗</div>

                <span>Thực thu trong tháng</span>

                <strong>
                    {{ number_format($monthlyRevenue, 0, ',', '.') }} đ
                </strong>

                <small>
                    Tháng {{ \Carbon\Carbon::parse($date)->format('m/Y') }}
                </small>

            </article>

        </div>

    </section>

    <!-- ================= DOANH THU ================= -->

    <section id="revenue" class="admin-section">

        <div class="dashboard-grid">

            <!-- Biểu đồ doanh thu -->

            <article class="admin-card">

                <div class="card-heading">

                    <div>

                        <h2>Doanh thu 7 ngày</h2>

                        <p>Thống kê theo ngày thực thu.</p>

                    </div>

                </div>

                @php
                    $chartMax = max(
                        1,
                        max(array_column(
                            $weeklyRevenue,
                            'amount'
                        ))
                    );
                @endphp

                <div class="chart-scroll">

                    <div class="revenue-chart">

                        @foreach($weeklyRevenue as $item)

                            <div class="chart-column">

                            <span class="chart-value">

                                {{ number_format(
                                    $item['amount'],
                                    0,
                                    ',',
                                    '.'
                                ) }} đ

                            </span>

                                <div class="chart-track">

                                    <div class="chart-bar"
                                         title="{{ number_format(
                                         $item['amount'],
                                         0,
                                         ',',
                                         '.'
                                     ) }} đ"
                                         style="height: {{ $item['amount'] / $chartMax * 100 }}%">

                                    </div>

                                </div>

                                <span class="chart-date">
                                {{ $item['date'] }}
                            </span>

                            </div>

                        @endforeach

                    </div>

                </div>

                <div class="revenue-total">

                    <span>Tổng thực thu 7 ngày</span>

                    <strong>

                        {{ number_format(
                            array_sum(array_column(
                                $weeklyRevenue,
                                'amount'
                            )),
                            0,
                            ',',
                            '.'
                        ) }} đ

                    </strong>

                </div>

            </article>

            <!-- Tỷ lệ giữ lịch -->

            <article class="admin-card">

                <div class="card-heading">

                    <div>

                        <h2>Tỷ lệ giữ lịch</h2>

                        <p>Hoạt động của từng sân trong ngày.</p>

                    </div>

                </div>

                @foreach($courtOccupancy as $item)

                    <div class="occupancy-item">

                        <div class="occupancy-label">

                            <strong>{{ $item['name'] }}</strong>

                            <span>{{ $item['percent'] }}%</span>

                        </div>

                        <div class="progress-track">

                            <div class="progress-fill"
                                 style="width: {{ $item['percent'] }}%">

                            </div>

                        </div>

                        <small>

                            {{ $item['hours'] }} giờ đã giữ lịch

                        </small>

                    </div>

                @endforeach

                <div class="unpaid-box">

                    <span>Tiền sân chưa thu trong ngày</span>

                    <strong>

                        {{ number_format(
                            $unpaidRevenue,
                            0,
                            ',',
                            '.'
                        ) }} đ

                    </strong>

                </div>

            </article>

        </div>

    </section>

    <!-- ================= LỊCH SÂN ================= -->

    <section id="schedule" class="admin-section">

        <article class="admin-card">

            <div class="card-heading">

                <div>

                    <h2>Lịch hoạt động của sân</h2>

                    <p>

                        Ngày
                        {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}

                    </p>

                </div>

                <a class="admin-btn primary"
                   href="#create-booking">

                    + Đặt sân

                </a>

            </div>

            <div class="schedule-legend">

                <span class="legend free">Còn trống</span>

                <span class="legend pending">Chờ xác nhận</span>

                <span class="legend confirmed">Đã đặt</span>

                <span class="legend blocked">Khóa sân</span>

            </div>

            <div class="admin-schedule">

                @include('partials.schedule')

            </div>

        </article>

    </section>

    <!-- ================= THÊM LỊCH ================= -->

    <section id="create-booking" class="admin-section">

        <div class="admin-card">

            <div class="card-heading">

                <div>

                    <h2>Thêm lịch đặt / Khóa sân</h2>

                    <p>
                        Dành cho khách gọi điện, nhắn Zalo
                        hoặc lịch bảo trì sân.
                    </p>

                </div>

            </div>

            <div class="admin-booking-layout">

                <aside class="booking-guide">

                    <img src="{{ asset('images/logo.png') }}"
                         alt="Bia Thắng Sân">

                    <h3>Quản lý đặt sân</h3>

                    <p>
                        Lịch do chủ sân tạo sẽ được
                        xác nhận ngay.
                    </p>

                    <hr>

                    <p>01. Chọn sân cần đặt</p>

                    <p>02. Chọn ngày và giờ</p>

                    <p>03. Nhập thông tin khách</p>

                    <p>04. Lưu lịch đặt sân</p>

                    <hr>

                    <small>
                        Chọn loại lịch Khóa sân / Bảo trì
                        nếu không muốn khách đặt vào khung giờ đó.
                    </small>

                </aside>

                <div class="admin-booking-form">

                    @include('partials.booking-form', [
                        'isAdmin' => true
                    ])

                </div>

            </div>

        </div>

    </section>

    <!-- ================= KHÁCH HÀNG ================= -->

    <section id="customers" class="admin-section">

        <article class="admin-card">

            <div class="card-heading">

                <div>

                    <h2>Danh sách khách đặt sân</h2>

                    <p>Quản lý lịch đặt, xác nhận và thanh toán.</p>

                </div>

                <span class="record-count"
                      id="record-count">

                {{ $bookings->count() }} lịch

            </span>

            </div>

            <!-- Bộ lọc danh sách -->

            <div class="customer-filters">

                <div>

                    <label for="customer-search">
                        Tìm khách hàng
                    </label>

                    <input type="search"
                           id="customer-search"
                           placeholder="Tên hoặc số điện thoại...">

                </div>

                <div>

                    <label for="court-filter">Sân</label>

                    <select id="court-filter">

                        <option value="">Tất cả sân</option>

                        @foreach($courts as $court)

                            <option value="{{ $court->id }}">
                                {{ $court->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <div>

                    <label for="status-filter">Trạng thái</label>

                    <select id="status-filter">

                        <option value="">Tất cả trạng thái</option>
                        <option value="pending">Chờ xác nhận</option>
                        <option value="confirmed">Đã xác nhận</option>
                        <option value="cancelled">Đã hủy</option>
                        <option value="blocked">Khóa sân</option>

                    </select>

                </div>

            </div>

            @php

                $statusLabels = [
                    'pending' => 'Chờ xác nhận',
                    'confirmed' => 'Đã xác nhận',
                    'cancelled' => 'Đã hủy',
                    'blocked' => 'Khóa sân'
                ];

            @endphp

            <div class="table-wrapper">

                <table class="customer-table">

                    <thead>

                    <tr>
                        <th>Mã lịch</th>
                        <th>Khách hàng</th>
                        <th>Sân / Khung giờ</th>
                        <th>Tiền sân</th>
                        <th>Trạng thái</th>
                        <th>Thanh toán</th>
                        <th>Ghi chú</th>
                        <th>Thao tác</th>
                    </tr>

                    </thead>

                    <tbody>

                    @foreach($bookings as $booking)

                        <tr class="booking-row"
                            data-court="{{ $booking->court_id }}"
                            data-status="{{ $booking->status }}"
                            data-search="{{ $booking->customer_name }} {{ $booking->phone }}">

                            <td>#{{ $booking->id }}</td>

                            <td>

                                <div class="customer-name">
                                    {{ $booking->customer_name }}
                                </div>

                                <small>
                                    {{ $booking->phone ?: '—' }}
                                </small>

                            </td>

                            <td>

                                <strong>{{ $booking->court->name }}</strong>

                                <small class="table-time">

                                    {{ substr($booking->start_time, 0, 5) }}
                                    -
                                    {{ substr($booking->end_time, 0, 5) }}

                                </small>

                            </td>

                            <td class="money-text">

                                {{ number_format(
                                    $booking->total_price,
                                    0,
                                    ',',
                                    '.'
                                ) }} đ

                            </td>

                            <td>

                            <span class="status-tag {{ $booking->status }}">

                                {{ $statusLabels[$booking->status] }}

                            </span>

                            </td>

                            <td>

                                @if(in_array($booking->status, [
                                    'blocked', 'cancelled'
                                ]))

                                    <span>—</span>

                                @elseif($booking->paid)

                                    <span class="status-tag paid">
                                    Đã thu
                                </span>

                                @else

                                    <span class="status-tag unpaid">
                                    Chưa thu
                                </span>

                                @endif

                            </td>

                            <td class="note-cell">
                                {{ $booking->note ?: '—' }}
                            </td>

                            <td>

                                <form method="POST"
                                      class="table-actions"
                                      action="{{ route(
                                      'admin.bookings.update',
                                      $booking
                                  ) }}">

                                    @csrf
                                    @method('PATCH')

                                    @if($booking->status === 'pending')

                                        <button name="action"
                                                value="confirm"
                                                class="action-confirm">

                                            Xác nhận

                                        </button>

                                    @endif

                                    @if($booking->status === 'confirmed')

                                        @if(!$booking->paid)

                                            <button name="action"
                                                    value="paid"
                                                    class="action-paid">

                                                Thu tiền

                                            </button>

                                        @else

                                            <button name="action"
                                                    value="unpaid"
                                                    class="action-neutral"
                                                    onclick="return confirm('Đã xử lý hoàn tiền hoặc ghi nhận nhầm?')">

                                                Bỏ ghi nhận thu

                                            </button>

                                        @endif

                                    @endif

                                    @if(!$booking->paid &&
                                        $booking->status !== 'cancelled')

                                        <button name="action"
                                                value="cancel"
                                                class="action-cancel"
                                                onclick="return confirm('Bạn có chắc chắn muốn hủy lịch này?')">

                                            Hủy lịch

                                        </button>

                                    @endif

                                </form>

                            </td>

                        </tr>

                    @endforeach

                    <tr id="empty-result"
                        @if($bookings->isNotEmpty()) hidden @endif>

                        <td colspan="8" class="empty-state">

                            Không có lịch đặt phù hợp.

                        </td>

                    </tr>

                    </tbody>

                </table>

            </div>

        </article>

    </section>

    <!-- ================= CÀI ĐẶT SÂN ================= -->

    <section id="court-settings" class="admin-section">

        <div class="card-heading">

            <div>

                <h2>Cài đặt hệ thống sân</h2>

                <p>Thay đổi tên và đơn giá thuê từng sân.</p>

            </div>

        </div>

        @php

            $courtImages = [
                1 => 'images/courts/pickleball-01.jpg',
                2 => 'images/courts/pickleball-02.jpg',
                3 => 'images/courts/tennis-01.jpg'
            ];

        @endphp

        <div class="admin-court-grid">

            @foreach($courts as $court)

                <article class="admin-card court-setting-card">

                    <img class="setting-court-image"
                         src="{{ asset(
                         $courtImages[$court->id]
                         ?? 'images/banner.jpg'
                     ) }}"
                         alt="{{ $court->name }}">

                    <div class="setting-court-content">

                    <span class="admin-eyebrow">
                        {{ strtoupper($court->sport) }}
                    </span>

                        <h3>{{ $court->name }}</h3>

                        <form method="POST"
                              action="{{ route(
                              'admin.courts.update',
                              $court
                          ) }}">

                            @csrf
                            @method('PATCH')

                            <label>Tên sân</label>

                            <input name="name"
                                   value="{{ $court->name }}"
                                   required>

                            <label>Giá thuê (VNĐ/giờ)</label>

                            <input type="number"
                                   name="hourly_rate"
                                   min="0"
                                   value="{{ $court->hourly_rate }}"
                                   required>

                            <button class="admin-btn primary"
                                    type="submit">

                                Lưu thay đổi

                            </button>

                        </form>

                    </div>

                </article>

            @endforeach

        </div>

    </section>

@endsection

@section('scripts')

    <script>

        // Tìm kiếm không phân biệt chữ hoa và dấu tiếng Việt

        function normalizeText(value) {

            return value
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .trim();
        }

        const searchInput =
            document.getElementById('customer-search');

        const courtFilter =
            document.getElementById('court-filter');

        const statusFilter =
            document.getElementById('status-filter');

        const bookingRows =
            document.querySelectorAll('.booking-row');

        function filterBookings() {

            const search = normalizeText(searchInput.value);

            const court = courtFilter.value;

            const status = statusFilter.value;

            let visible = 0;

            bookingRows.forEach(row => {

                const matchSearch = normalizeText(
                    row.dataset.search
                ).includes(search);

                const matchCourt =
                    !court || row.dataset.court === court;

                const matchStatus =
                    !status || row.dataset.status === status;

                const show =
                    matchSearch && matchCourt && matchStatus;

                row.hidden = !show;

                if (show) {
                    visible++;
                }

            });

            document.getElementById('record-count')
                .textContent = visible + ' lịch';

            document.getElementById('empty-result')
                .hidden = visible !== 0;
        }

        searchInput.addEventListener(
            'input',
            filterBookings
        );

        courtFilter.addEventListener(
            'change',
            filterBookings
        );

        statusFilter.addEventListener(
            'change',
            filterBookings
        );

        filterBookings();

    </script>

@endsection
