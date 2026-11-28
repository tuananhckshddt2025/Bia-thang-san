<form method="POST"
      action="{{ route($isAdmin
          ? 'admin.bookings.store'
          : 'bookings.store') }}">

    @csrf

    <label>Chọn sân</label>
    <select name="court_id" id="court_id" required>

        @foreach($courts as $court)
            <option value="{{ $court->id }}"
                    data-rate="{{ $court->hourly_rate }}"
                @selected(old('court_id') == $court->id)>

                {{ $court->name }} -
                {{ number_format($court->hourly_rate, 0, ',', '.') }} đ/giờ

            </option>
        @endforeach

    </select>

    @if($isAdmin)
        <label>Loại lịch</label>
        <select name="type" id="booking_type">
            <option value="normal">Khách đặt sân</option>
            <option value="blocked">Khóa sân / Bảo trì</option>
        </select>
    @endif

    <label>Ngày đặt</label>
    <input type="date"
           name="booking_date"
           min="{{ today()->toDateString() }}"
           max="{{ today()->addDays(config('court.advance_days'))->toDateString() }}"
           value="{{ old('booking_date', max($date, today()->toDateString())) }}"
           required>

    <div class="grid">
        <div>
            <label>Giờ bắt đầu</label>
            <select name="start_time" id="start_time">
                @foreach(array_slice($times, 0, -1) as $time)
                    <option value="{{ $time }}"
                        @selected(old('start_time', '17:00') == $time)>
                        {{ $time }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Giờ kết thúc</label>
            <select name="end_time" id="end_time">
                @foreach(array_slice($times, 1) as $time)
                    <option value="{{ $time }}"
                        @selected(old('end_time', '18:00') == $time)>
                        {{ $time }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <label>Họ và tên</label>
    <input type="text"
           name="customer_name"
           maxlength="100"
           value="{{ old('customer_name') }}">

    <label>Số điện thoại</label>
    <input type="tel"
           name="phone"
           maxlength="20"
           value="{{ old('phone') }}">

    <label>Ghi chú</label>
    <textarea name="note"
              maxlength="500"
              rows="3">{{ old('note') }}</textarea>

    <p class="price" id="total_price">0 đ</p>

    <button type="submit">Lưu lịch đặt sân</button>

</form>

<script>
    function toMinutes(time) {
        const [hour, minute] = time.split(':').map(Number);
        return hour * 60 + minute;
    }

    function calculatePrice() {
        const court = document.getElementById('court_id');

        const rate = Number(
            court.options[court.selectedIndex].dataset.rate
        );

        const start = toMinutes(
            document.getElementById('start_time').value
        );

        const end = toMinutes(
            document.getElementById('end_time').value
        );

        const type = document.getElementById('booking_type');

        const output = document.getElementById('total_price');

        if (end <= start) {
            output.textContent = 'Khung giờ không hợp lệ';
            return;
        }

        const price = type?.value === 'blocked'
            ? 0
            : Math.round((end - start) / 60 * rate);

        output.textContent =
            'Tạm tính: ' + price.toLocaleString('vi-VN') + ' đ';
    }

    ['court_id', 'start_time', 'end_time', 'booking_type']
        .forEach(id => {
            document.getElementById(id)
                ?.addEventListener('change', calculatePrice);
        });

    calculatePrice();
</script>
