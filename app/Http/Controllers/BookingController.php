<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    public function index(
        Request $request,
        BookingService $service
    ) {
        $request->validate([
            'date' => 'nullable|date_format:Y-m-d'
        ]);

        $date = $request->input('date', today()->toDateString());

        $courts = Court::orderBy('id')->get();

        $bookings = Booking::query()
            ->select(
                'court_id',
                'booking_date',
                'start_time',
                'end_time',
                'status'
            )
            ->where('booking_date', $date)
            ->where('status', '!=', 'cancelled')
            ->get();

        $times = $service->times();

        return view('home', compact(
            'courts', 'bookings', 'date', 'times'
        ));
    }

    public function store(
        Request $request,
        BookingService $service
    ) {
        $owner = $request->routeIs('admin.bookings.store');

        $blocked = $owner &&
            $request->input('type') === 'blocked';

        $data = $request->validate([
            'court_id' => 'required|exists:courts,id',

            'customer_name' => $blocked
                ? 'nullable|string|max:100'
                : 'required|string|max:100',

            'phone' => $blocked
                ? 'nullable|string|max:20'
                : ['required', 'regex:/^\+?[0-9]{9,15}$/'],

            'booking_date' => [
                'required',
                'date_format:Y-m-d',
                'after_or_equal:today',
                'before_or_equal:'.today()
                    ->addDays(config('court.advance_days'))
                    ->toDateString()
            ],

            'start_time' => [
                'required',
                Rule::in($service->times())
            ],

            'end_time' => [
                'required',
                Rule::in($service->times())
            ],

            'note' => 'nullable|string|max:500'
        ], [
            'customer_name.required' => 'Vui lòng nhập họ tên.',
            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.regex' => 'Số điện thoại không hợp lệ.'
        ]);

        if ($blocked) {
            $data['customer_name'] = 'Bảo trì / Khóa sân';
        }

        $status = $blocked
            ? 'blocked'
            : ($owner ? 'confirmed' : 'pending');

        $booking = $service->create($data, $status);

        return redirect()->route(
            $owner ? 'admin.dashboard' : 'home',
            ['date' => $data['booking_date']]
        )->with(
            'success',
            'Tạo lịch thành công. Mã lịch: #'.$booking->id
        );
    }
}
