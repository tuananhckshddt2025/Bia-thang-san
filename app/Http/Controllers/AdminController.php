<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{

    public function index(
        Request $request,
        BookingService $service
    ) {
        $request->validate([
            'date' => 'nullable|date_format:Y-m-d'
        ]);

        $date = $request->input('date')
            ?: today()->toDateString();

        $selectedDate = Carbon::parse($date);

        // 1. Danh sách sân

        $courts = Court::orderBy('id')->get();

        // 2. Danh sách lịch đặt trong ngày

        $bookings = Booking::with('court')
            ->where('booking_date', $date)
            ->orderBy('start_time')
            ->get();

        // 3. Thống kê lịch đặt

        $totalBookings = $bookings
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $pendingBookings = $bookings
            ->where('status', 'pending')
            ->count();

        $confirmedBookings = $bookings
            ->where('status', 'confirmed')
            ->count();

        $cancelledBookings = $bookings
            ->where('status', 'cancelled')
            ->count();

        // 4. Tiền thực thu trong ngày

        $dailyRevenue = Booking::where('paid', true)
            ->where('status', 'confirmed')
            ->whereDate('paid_at', $date)
            ->sum('total_price');

        // 5. Tiền thực thu trong tháng

        $monthStart = $selectedDate->copy()->startOfMonth();

        $nextMonth = $monthStart->copy()->addMonth();

        $monthlyRevenue = Booking::where('paid', true)
            ->where('status', 'confirmed')
            ->where('paid_at', '>=', $monthStart)
            ->where('paid_at', '<', $nextMonth)
            ->sum('total_price');

        // 6. Tổng tiền chưa thu của lịch đã xác nhận
        // trong ngày được chọn

        $unpaidRevenue = $bookings
            ->where('status', 'confirmed')
            ->where('paid', false)
            ->sum('total_price');

        // 7. Biểu đồ doanh thu 7 ngày

        $chartStart = $selectedDate->copy()
            ->subDays(6)
            ->startOfDay();

        $chartEnd = $selectedDate->copy()
            ->addDay()
            ->startOfDay();

        $revenueData = Booking::query()
            ->where('paid', true)
            ->where('status', 'confirmed')
            ->where('paid_at', '>=', $chartStart)
            ->where('paid_at', '<', $chartEnd)
            ->selectRaw(
                'DATE(paid_at) as day, SUM(total_price) as revenue'
            )
            ->groupByRaw('DATE(paid_at)')
            ->pluck('revenue', 'day');

        $weeklyRevenue = [];

        for ($i = 0; $i < 7; $i++) {

            $day = $chartStart->copy()->addDays($i);

            $weeklyRevenue[] = [
                'date' => $day->format('d/m'),
                'amount' => (int) (
                    $revenueData[$day->toDateString()] ?? 0
                )
            ];
        }

        // 8. Khung giờ hoạt động

        $times = $service->times();

        $totalSlots = max(1, count($times) - 1);

        // 9. Tỷ lệ giữ lịch của từng sân

        $courtOccupancy = [];

        foreach ($courts as $court) {

            $courtBookings = $bookings
                ->where('court_id', $court->id)
                ->whereIn('status', ['pending', 'confirmed']);

            $reservedSlots = 0;

            for ($i = 0; $i < count($times) - 1; $i++) {

                $occupied = $courtBookings->contains(
                    function ($booking) use ($times, $i) {

                        return substr($booking->start_time, 0, 5)
                            < $times[$i + 1]

                            && substr($booking->end_time, 0, 5)
                            > $times[$i];
                    }
                );

                if ($occupied) {
                    $reservedSlots++;
                }
            }

            $courtOccupancy[] = [
                'name' => $court->name,

                'hours' => $reservedSlots
                    * config('court.slot_minutes') / 60,

                'percent' => round(
                    $reservedSlots / $totalSlots * 100
                )
            ];
        }

        // 10. Điều hướng ngày

        $previousDate = $selectedDate->copy()
            ->subDay()
            ->toDateString();

        $nextDate = $selectedDate->copy()
            ->addDay()
            ->toDateString();

        // 11. Truyền dữ liệu sang giao diện

        return view('admin.dashboard', compact(
            'date',
            'courts',
            'bookings',
            'times',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'cancelledBookings',
            'dailyRevenue',
            'monthlyRevenue',
            'unpaidRevenue',
            'weeklyRevenue',
            'courtOccupancy',
            'previousDate',
            'nextDate'
        ));
    }


    public function update(
        Request $request,
        Booking $booking
    ) {
        $request->validate([
            'action' => 'required|in:confirm,cancel,paid,unpaid'
        ]);

        DB::transaction(function () use ($request, $booking) {

            $booking = Booking::query()
                ->lockForUpdate()
                ->findOrFail($booking->id);

            switch ($request->action) {

                case 'confirm':

                    abort_unless(
                        $booking->status === 'pending',
                        409
                    );

                    $booking->status = 'confirmed';
                    break;

                case 'cancel':

                    if ($booking->paid) {
                        throw ValidationException::withMessages([
                            'action' => 'Cần xử lý hoàn tiền trước khi hủy lịch.'
                        ]);
                    }

                    $booking->status = 'cancelled';
                    break;

                case 'paid':

                    abort_unless(
                        $booking->status === 'confirmed',
                        409
                    );

                    if (!$booking->paid) {
                        $booking->paid = true;
                        $booking->paid_at = now();
                    }

                    break;

                case 'unpaid':

                    $booking->paid = false;
                    $booking->paid_at = null;
                    break;
            }

            $booking->save();
        });

        return back()->with(
            'success',
            'Đã cập nhật lịch đặt sân.'
        );
    }

    public function updateCourt(
        Request $request,
        Court $court
    ) {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'hourly_rate' => 'required|integer|min:0|max:100000000'
        ]);

        $court->update($data);

        return back()->with(
            'success',
            'Đã cập nhật thông tin sân.'
        );
    }
}
