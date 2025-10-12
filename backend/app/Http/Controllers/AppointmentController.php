<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use App\Events\AppointmentUpdated;

class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Appointment::with(['complaint','official'])->latest('scheduled_at');
        if ($status = $request->query('status')) { $query->where('status', $status); }
        return $query->paginate(20);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'complaint_id' => 'required|exists:complaints,id',
            'official_id' => 'nullable|exists:users,id',
            'scheduled_at' => 'required|date',
            'location' => 'nullable|string|max:150',
            'status' => 'nullable|in:proposed,accepted,rescheduled,cancelled,completed',
            'notes' => 'nullable|string'
        ]);
        $appointment = Appointment::create($validated);
        event(new AppointmentUpdated($appointment));
        return response()->json($appointment->load(['complaint','official']), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Appointment $appointment)
    {
        return $appointment->load(['complaint','official']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Appointment $appointment)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $validated = $request->validate([
            'scheduled_at' => 'sometimes|date',
            'location' => 'sometimes|string|max:150',
            'status' => 'sometimes|in:proposed,accepted,rescheduled,cancelled,completed',
            'notes' => 'nullable|string'
        ]);
        $appointment->update($validated);
        event(new AppointmentUpdated($appointment));
        return $appointment->fresh()->load(['complaint','official']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return response()->noContent();
    }
}
