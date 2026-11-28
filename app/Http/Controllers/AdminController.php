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

        $date = $request->input(
            'date',
            today()->toDateString()
        );

        $courts = Court::orderBy('id')->get();

        $bookings = Booking::with('court')
            ->where('booking_date', $date)
            ->orderBy('start_time')
            ->get();

        $totalBookings = $bookings
            ->whereIn('status', ['pending', 'confirmed'])
            ->count();

        $pendingBookings = $bookings
            ->where('status', 'pending')
            ->count();

        $dailyRevenue = Booking::where('paid', true)
            ->where('status', 'confirmed')
            ->whereDate('paid_at', $date)
            ->sum('total_price');

        $monthStart = Carbon::parse($date)->startOfMonth();

        $nextMonth = $monthStart->copy()->addMonth();

        $monthlyRevenue = Booking::where('paid', true)
            ->where('status', 'confirmed')
            ->where('paid_at', '>=', $monthStart)
            ->where('paid_at', '<', $nextMonth)
            ->sum('total_price');

        $times = $service->times();

        return view('admin.dashboard', compact(
            'date',
            'courts',
            'bookings',
            'times',
            'totalBookings',
            'pendingBookings',
            'dailyRevenue',
            'monthlyRevenue'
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
