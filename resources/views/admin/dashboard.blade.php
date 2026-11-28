@extends('layouts.app')

@section('title', 'Quản lý sân')

@section('content')

    <h1>QUẢN LÝ ĐẶT SÂN</h1>

    <div class="card">

        <form method="GET"
              action="{{ route('admin.dashboard') }}">

            <label>Ngày quản lý</label>

            <input type="date"
                   name="date"
                   value="{{ $date }}"
                   onchange="this.form.submit()">

        </form>

    </div>

    <div class="grid">

        <div class="card">
            <h3>Tổng lịch đặt trong ngày</h3>
            <p class="price">{{ $totalBookings }}</p>
        </div>

        <div class="card">
            <h3>Chờ xác nhận</h3>
            <p class="price">{{ $pendingBookings }}</p>
        </div>

        <div class="card">
            <h3>Tiền thực thu trong ngày</h3>

            <p class="price">
                {{ number_format($dailyRevenue, 0, ',', '.') }} đ
            </p>
        </div>

    </div>

    <div class="card">

        <h3>Tiền thực thu tháng {{ substr($date, 0, 7) }}</h3>

        <p class="price">
            {{ number_format($monthlyRevenue, 0, ',', '.') }} đ
        </p>

    </div>

    <div class="card">

        <h2>Lịch hoạt động của 3 sân</h2>

        @include('partials.schedule')

    </div>

    <div class="card">

        <h2>Thêm lịch đặt / Khóa sân</h2>

        @include('partials.booking-form', [
            'isAdmin' => true
        ])

    </div>

    <div class="card">

        <h2>Danh sách khách đặt sân</h2>

        <div class="table-wrapper">

            <table>

                <thead>
                <tr>
                    <th>Mã</th>
                    <th>Sân</th>
                    <th>Khách hàng</th>
                    <th>Điện thoại</th>
                    <th>Khung giờ</th>
                    <th>Số tiền</th>
                    <th>Trạng thái</th>
                    <th>Thanh toán</th>
                    <th>Ghi chú</th>
                    <th>Thao tác</th>
                </tr>
                </thead>

                <tbody>

                @php
                    $labels = [
                        'pending' => 'Chờ xác nhận',
                        'confirmed' => 'Đã xác nhận',
                        'cancelled' => 'Đã hủy',
                        'blocked' => 'Khóa sân'
                    ];
                @endphp

                @forelse($bookings as $booking)

                    <tr>
                        <td>#{{ $booking->id }}</td>

                        <td>{{ $booking->court->name }}</td>

                        <td>{{ $booking->customer_name }}</td>

                        <td>{{ $booking->phone }}</td>

                        <td>
                            {{ substr($booking->start_time, 0, 5) }}
                            -
                            {{ substr($booking->end_time, 0, 5) }}
                        </td>

                        <td>
                            {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>

                        <td class="slot-{{ $booking->status }}">
                            {{ $labels[$booking->status] }}
                        </td>

                        <td>
                            @if($booking->status === 'blocked')
                                Không áp dụng
                            @else
                                {{ $booking->paid ? 'Đã thu' : 'Chưa thu' }}
                            @endif
                        </td>

                        <td>{{ $booking->note }}</td>

                        <td>

                            <form class="actions"
                                  method="POST"
                                  action="{{ route('admin.bookings.update', $booking) }}">

                                @csrf
                                @method('PATCH')

                                @if($booking->status === 'pending')

                                    <button name="action" value="confirm">
                                        Xác nhận
                                    </button>

                                @endif

                                @if($booking->status === 'confirmed')

                                    @if($booking->paid)

                                        <button name="action"
                                                value="unpaid"
                                                onclick="return confirm('Đã xử lý hoàn tiền hoặc ghi nhận nhầm?')">
                                            Bỏ ghi nhận thu
                                        </button>

                                    @else

                                        <button name="action" value="paid">
                                            Đã thu tiền
                                        </button>

                                    @endif

                                @endif

                                @if(!$booking->paid && $booking->status !== 'cancelled')

                                    <button class="danger"
                                            name="action"
                                            value="cancel"
                                            onclick="return confirm('Bạn có chắc muốn hủy lịch này?')">
                                        Hủy lịch
                                    </button>

                                @endif

                            </form>

                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="10">
                            Chưa có lịch đặt trong ngày.
                        </td>
                    </tr>

                @endforelse

                </tbody>
            </table>

        </div>

    </div>

    <h2>Cấu hình giá thuê sân</h2>

    <div class="grid">

        @foreach($courts as $court)

            <div class="card">

                <form method="POST"
                      action="{{ route('admin.courts.update', $court) }}">

                    @csrf
                    @method('PATCH')

                    <label>Tên sân</label>

                    <input name="name"
                           value="{{ $court->name }}"
                           required>

                    <label>Giá thuê VNĐ/giờ</label>

                    <input type="number"
                           name="hourly_rate"
                           min="0"
                           value="{{ $court->hourly_rate }}"
                           required>

                    <br><br>

                    <button>Lưu thay đổi</button>

                </form>

            </div>

        @endforeach

    </div>

@endsection
