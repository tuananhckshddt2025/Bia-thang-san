<div class="table-wrapper">
    <table>
        <thead>
        <tr>
            <th>Khung giờ</th>

            @foreach($courts as $court)
                <th>{{ $court->name }}</th>
            @endforeach
        </tr>
        </thead>

        <tbody>

        @for($i = 0; $i < count($times) - 1; $i++)

            <tr>
                <td>
                    {{ $times[$i] }} -
                    {{ $times[$i + 1] }}
                </td>

                @foreach($courts as $court)

                    @php
                        $booking = $bookings->first(
                            function ($b) use ($court, $times, $i) {
                                return $b->court_id == $court->id
                                    && $b->status !== 'cancelled'
                                    && substr($b->start_time, 0, 5)
                                        < $times[$i + 1]
                                    && substr($b->end_time, 0, 5)
                                        > $times[$i];
                            }
                        );

                        $status = $booking?->status ?? 'free';

                        $labels = [
                            'free' => 'Còn trống',
                            'pending' => 'Chờ duyệt',
                            'confirmed' => 'Đã đặt',
                            'blocked' => 'Khóa sân'
                        ];
                    @endphp

                    <td class="slot-{{ $status }}">
                        {{ $labels[$status] }}
                    </td>

                @endforeach
            </tr>

        @endfor

        </tbody>
    </table>
</div>
