<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Court;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function times(): array
    {
        $times = [];

        for (
            $i = config('court.open_hour') * 60;
            $i <= config('court.close_hour') * 60;
            $i += config('court.slot_minutes')
        ) {
            $times[] = sprintf(
                '%02d:%02d',
                intdiv($i, 60),
                $i % 60
            );
        }

        return $times;
    }

    public function create(array $data, string $status): Booking
    {
        return DB::transaction(function () use ($data, $status) {

            // Khoá bản ghi sân trong lúc xử lý đặt sân.
            $court = Court::query()
                ->lockForUpdate()
                ->findOrFail($data['court_id']);

            $start = Carbon::parse(
                $data['booking_date'].' '.$data['start_time']
            );

            $end = Carbon::parse(
                $data['booking_date'].' '.$data['end_time']
            );

            if ($end->lessThanOrEqualTo($start)) {
                throw ValidationException::withMessages([
                    'end_time' => 'Giờ kết thúc phải sau giờ bắt đầu.'
                ]);
            }

            if ($start->isPast()) {
                throw ValidationException::withMessages([
                    'start_time' => 'Không thể đặt sân trong quá khứ.'
                ]);
            }

            // Tìm lịch bị trùng thời gian.
            $conflict = Booking::query()
                ->where('court_id', $court->id)
                ->where('booking_date', $data['booking_date'])
                ->whereIn('status', [
                    'pending',
                    'confirmed',
                    'blocked'
                ])
                ->where('start_time', '<', $data['end_time'])
                ->where('end_time', '>', $data['start_time'])
                ->lockForUpdate()
                ->first();

            if ($conflict) {
                throw ValidationException::withMessages([
                    'start_time' => 'Khung giờ này không còn trống.'
                ]);
            }

            $minutes = $start->diffInMinutes($end);

            $price = (int) round(
                $minutes / 60 * $court->hourly_rate
            );

            return Booking::create([
                'court_id' => $court->id,
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'] ?? null,
                'booking_date' => $data['booking_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'total_price' => $status === 'blocked' ? 0 : $price,
                'status' => $status,
                'paid' => false,
                'note' => $data['note'] ?? null
            ]);

        }, 3);
    }
}
