<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = Reservation::orderByDesc('date')->orderByDesc('id')->paginate(20);

        return view('admin.reservations', compact('reservations'));
    }

    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate(['status' => 'required|in:pending,confirmed,cancelled']);
        $reservation->update($data);

        return back()->with('success', 'تم تحديث حالة الحجز.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return back()->with('success', 'تم حذف الحجز.');
    }
}
