<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Table;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function store (Request $request)
    {
        $request->validate([
            'table_id' => ['required', 'exists:tables,id'],
            'duration_minutes' => ['required', 'integer', 'min:5'],
            'player_one_name' => ['nullable', 'string', 'max:100'],
            'player_two_name' => ['nullable', 'string', 'max:100'],
        ]);

        $table = Table::findOrFail($request->table_id);

        if ($table->status !== 'vacant')
        {
            return back()->with('error', 'Table is being used');
        }

        $startTime = Carbon::now();
        $expectedEndTime = $startTime->copy()->addMinutes($request->duration_minutes);

        //creating new booking
        $booking = Booking::create([
            'table_id' => $table->id,
            'player_one_name' => $request->player_one_name ?? 'Anonymous',
            'player_two_name' => $request->player_two_name ?? 'Anonymous',
            'duration_minutes' => $request->duration_minutes,
            'start_time' => $startTime,
            'expected_end_time' => $expectedEndTime,
        ]);

        //status update
        $table->status = 'occupied';
        $table->active_booking_id = $booking->id;
        $table->save();

        return redirect()->route('dashboard')->with('success', "Session started on {$table->name}.");
    }
}
