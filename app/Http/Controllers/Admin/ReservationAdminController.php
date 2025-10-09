<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Plot;
use App\Models\Application;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReservationAdminController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Reservations/Index', [
            'reservations' => Reservation::with(['plot:id,lot_number,status','application:id,applicant_name'])
                ->latest()
                ->paginate(15),
            'availablePlots' => Plot::available()->get(['id','lot_number','status']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'plot_id'            => 'required|exists:plots,id',
            'reserved_by_name'   => 'required|string|max:255',
            'reserved_by_email'  => 'nullable|email|max:255',
            'reserved_by_phone'  => 'nullable|string|max:50',
            'application_id'     => 'nullable|exists:applications,id',
            'start_date'         => 'nullable|date',
            'expires_at'         => 'nullable|date|after_or_equal:start_date',
            'notes'              => 'nullable|string',
        ]);

        // Create reservation
        $res = Reservation::create($data);

        // Mark plot reserved (only if it’s currently vacant)
        $plot = Plot::find($data['plot_id']);
        if ($plot && $plot->status === 'vacant') {
            $plot->update(['status' => 'reserved']);
        }

        return back()->with('success', 'Reservation created.');
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,reserved,confirmed,cancelled,expired',
        ]);

        $reservation->update(['status' => $data['status']]);

        // Sync plot status based on reservation state:
        $plot = $reservation->plot;

        if ($data['status'] === 'confirmed') {
            // Usually after payment/contract; still not interred (occupied) yet
            if ($plot->status !== 'occupied') {
                $plot->update(['status' => 'reserved']);
            }
        }

        if (in_array($data['status'], ['cancelled','expired'])) {
            // Release plot only if no other active reservations exist
            $otherActive = $plot->reservations()
                ->where('id', '!=', $reservation->id)
                ->whereIn('status', ['reserved','confirmed'])
                ->exists();

            if (!$otherActive && $plot->status !== 'occupied') {
                $plot->update(['status' => 'vacant']);
            }
        }

        return back()->with('success', 'Reservation status updated.');
    }

    public function destroy(Reservation $reservation)
    {
        $plot = $reservation->plot;

        $reservation->delete();

        // Release plot if no other active reservations and not occupied
        $otherActive = $plot->reservations()->whereIn('status',['reserved','confirmed'])->exists();
        if (!$otherActive && $plot->status !== 'occupied') {
            $plot->update(['status' => 'vacant']);
        }

        return back()->with('success','Reservation deleted.');
    }
}
