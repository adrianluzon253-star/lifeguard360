<?php

namespace App\Http\Controllers;

use App\Models\Emergency;
use App\Models\Responder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResponderController extends Controller
{
    // ── Index ──────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Responder::query();

        // Only eager load assignedEmergency if the relationship/column exists
        try {
            $query->with('assignedEmergency');
        } catch (\Exception $e) {
            // silently skip if relation not available
        }

        // ── Search ─────────────────────────────────────────────────────────
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('badge_number', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // ── Status filter ──────────────────────────────────────────────────
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // ── Unit filter ────────────────────────────────────────────────────
        if ($request->filled('unit')) {
            $query->where('unit', $request->unit);
        }

        $responders = $query->orderBy('name')->paginate(15);

        // ── Stats ──────────────────────────────────────────────────────────
        $stats = [
            'total'      => Responder::count(),
            'available'  => Responder::where('status', 'available')->count(),
            'responding' => Responder::where('status', 'responding')->count(),
            'on_duty'    => Responder::where('status', 'on_duty')->count(),
            'off_duty'   => Responder::where('status', 'off_duty')->count(),
        ];

        return view('responders.index', compact('responders', 'stats'));
    }

    // ── Create ─────────────────────────────────────────────────────────────

    public function create()
    {
        $emergencies = Emergency::where('status', '!=', 'resolved')->get();
        return view('responders.create', compact('emergencies'));
    }

    // ── Store ──────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'badge_number'          => 'required|string|unique:responders,badge_number',
            'unit'                  => 'required|in:Police,Fire,Medical,Rescue',
            'role'                  => 'nullable|string|max:255',
            'phone'                 => 'nullable|string|max:20',
            'email'                 => 'nullable|email|unique:responders,email',
            'password'              => 'nullable|string|min:6',
            'status'                => 'required|in:available,responding,on_duty,off_duty',
            'location'              => 'nullable|string|max:255',
            'assigned_emergency_id' => 'nullable|exists:emergencies,id',
        ]);

        $data = $request->except('password');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Auto-set status if emergency is assigned
        if (!empty($data['assigned_emergency_id'])) {
            $data['status'] = 'responding';
        }

        Responder::create($data);

        return redirect()->route('responders.index')
            ->with('success', 'Responder added successfully.');
    }

    // ── Show ───────────────────────────────────────────────────────────────

    public function show(Responder $responder)
    {
        try {
            $responder->load('assignedEmergency');
        } catch (\Exception $e) {
            // silently skip if relation not available
        }

        return view('responders.show', compact('responder'));
    }

    // ── Edit ───────────────────────────────────────────────────────────────

    public function edit(Responder $responder)
    {
        $emergencies = Emergency::where('status', '!=', 'resolved')->get();
        return view('responders.edit', compact('responder', 'emergencies'));
    }

    // ── Update ─────────────────────────────────────────────────────────────

    public function update(Request $request, Responder $responder)
    {
        $request->validate([
            'name'                  => 'required|string|max:255',
            'badge_number'          => 'required|string|unique:responders,badge_number,' . $responder->id,
            'unit'                  => 'required|in:Police,Fire,Medical,Rescue',
            'role'                  => 'nullable|string|max:255',
            'phone'                 => 'nullable|string|max:20',
            'email'                 => 'nullable|email|unique:responders,email,' . $responder->id,
            'password'              => 'nullable|string|min:6',
            'status'                => 'required|in:available,responding,on_duty,off_duty',
            'location'              => 'nullable|string|max:255',
            'assigned_emergency_id' => 'nullable|exists:emergencies,id',
        ]);

        $data = $request->except('password');

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Auto-set status based on assignment
        if (!empty($data['assigned_emergency_id'])) {
            $data['status'] = 'responding';
        } elseif (
            isset($data['assigned_emergency_id']) &&
            empty($data['assigned_emergency_id']) &&
            $responder->assigned_emergency_id
        ) {
            $data['status'] = 'available';
        }

        $responder->update($data);

        return redirect()->route('responders.index')
            ->with('success', 'Responder updated successfully.');
    }

    // ── Destroy ────────────────────────────────────────────────────────────

    public function destroy(Responder $responder)
    {
        $responder->delete();

        return redirect()->route('responders.index')
            ->with('success', 'Responder removed successfully.');
    }

    // ── Update Status (quick patch) ────────────────────────────────────────

    public function updateStatus(Request $request, Responder $responder)
    {
        $request->validate([
            'status' => 'required|in:available,responding,on_duty,off_duty',
        ]);

        $responder->update(['status' => $request->status]);

        return redirect()->back()
            ->with('success', 'Status updated to ' . ucfirst(str_replace('_', ' ', $request->status)) . '.');
    }
}
