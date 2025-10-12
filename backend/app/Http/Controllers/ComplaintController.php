<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Events\ComplaintCreated;

class ComplaintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Complaint::query()->latest();
        if ($status = $request->query('status')) { $query->where('status', $status); }
        if ($type = $request->query('type')) { $query->where('complaint_type', $type); }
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
            'name' => 'required|string|max:120',
            'phone' => 'required|string|max:20',
            'national_id' => 'nullable|string|max:50',
            'kebele_id' => 'nullable|integer',
            'sub_city_id' => 'nullable|integer',
            'complaint_type' => 'required|string|max:120',
            'description' => 'required|string',
        ]);

        $validated['tracking_id'] = 'C-'.Str::upper(Str::random(8));
        $validated['user_id'] = $request->user()?->id;

        $complaint = Complaint::create($validated);
        event(new ComplaintCreated($complaint));
        return response()->json($complaint, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Complaint $complaint)
    {
        return $complaint->load('appointments');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Complaint $complaint)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Complaint $complaint)
    {
        $validated = $request->validate([
            'status' => 'sometimes|in:pending,solved,forwarded,expired',
            'assigned_official_id' => 'sometimes|integer|exists:users,id',
            'complaint_type' => 'sometimes|string|max:120',
            'description' => 'sometimes|string',
        ]);
        $complaint->update($validated);
        return $complaint->fresh();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Complaint $complaint)
    {
        $complaint->delete();
        return response()->noContent();
    }
}
