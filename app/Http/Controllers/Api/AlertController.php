<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Emergency;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AlertController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'type'        => 'required|in:fire,flood,crime,medical,gas_leak,hostage,accident,earthquake',
            'severity'    => 'required|in:low,medium,high,critical',
            'location'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors'  => $validator->errors()
            ], 422);
        }

        $emergency = Emergency::create([
            'title'       => $request->title,
            'type'        => $request->type,
            'severity'    => $request->severity,
            'status'      => 'active',
            'location'    => $request->location,
            'description' => $request->description,
            'latitude'    => $request->latitude,
            'longitude'   => $request->longitude,
            'reported_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Alert created successfully',
            'data'    => $this->formatEmergency($emergency),
        ], 201);
    }

    public function index()
    {
        $emergencies = Emergency::orderBy('reported_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data'    => $emergencies->map(fn($e) => $this->formatEmergency($e)),
        ]);
    }

    public function show($id)
    {
        $emergency = Emergency::find($id);

        if (!$emergency) {
            return response()->json([
                'success' => false,
                'message' => 'Alert not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data'    => $this->formatEmergency($emergency),
        ]);
    }

    // ── Helper: format emergency with image_url ─────────────────────────
    private function formatEmergency(Emergency $e): array
    {
        // Try to get first image from images relationship or images column
        $imageUrl = null;

        // If Emergency has an images() relationship (HasMany)
        if (method_exists($e, 'images')) {
            $firstImage = $e->images()->first();
            if ($firstImage && isset($firstImage->path)) {
                $imageUrl = asset('storage/' . $firstImage->path);
            }
        }

        // Fallback: if there's a single image_path column on the emergency itself
        if (!$imageUrl && !empty($e->image_path)) {
            $imageUrl = asset('storage/' . $e->image_path);
        }

        // Fallback: if there's an images JSON column
        if (!$imageUrl && !empty($e->images) && is_array($e->images)) {
            $imageUrl = asset('storage/' . $e->images[0]);
        }

        return [
            'id'          => $e->id,
            'title'       => $e->title,
            'type'        => $e->type,
            'severity'    => $e->severity,
            'status'      => $e->status,
            'location'    => $e->location,
            'description' => $e->description,
            'latitude'    => $e->latitude,
            'longitude'   => $e->longitude,
            'reported_at' => $e->reported_at,
            'resolved_at' => $e->resolved_at,
            'image_url'   => $imageUrl,   // ← used by the map info window
        ];
    }
}
