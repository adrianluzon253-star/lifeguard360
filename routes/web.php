<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Controllers\EmergencyController;

// ── Debug test route ────────────────────────────────────────────────────────
Route::get('/test-firebase', function () {
    $firebase = app(\App\Services\FirebaseService::class);
    $reports = $firebase->getAllEmergencyReports();
    dd($reports);
});

// ── Root redirect ───────────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// ── Dashboard ───────────────────────────────────────────────────────────────
Route::get('/dashboard', function () {
    $firebase = app(\App\Services\FirebaseService::class);
    $all = collect($firebase->getAllEmergencyReports());

    $mapped = $all->map(function ($r) {
        $type     = strtolower($r['EmergencyType'] ?? 'other');
        $status   = strtolower($r['Status'] ?? 'pending');
        $priority = strtolower($r['Priority'] ?? 'high');

        try {
            $date = \Carbon\Carbon::parse($r['CreatedAt'] ?? now());
        } catch (\Exception $e) {
            $date = now();
        }

        $icons = [
            'fire'     => '🔥',
            'flood'    => '🌊',
            'crime'    => '🚔',
            'medical'  => '🚑',
            'accident' => '🚗',
            'sos'      => '🆘',
            'other'    => '⚡',
        ];

        return (object) [
            'id'             => $r['firebase_id']    ?? $r['ReportId']    ?? uniqid(),
            'firebase_id'    => $r['firebase_id']    ?? $r['ReportId']    ?? '',
            'firebase_label' => $r['firebase_label'] ?? $r['ReportLabel'] ?? '',
            'title'          => ucfirst($type) . ' Emergency — ' . ($r['Barangay'] ?? 'Unknown'),
            'type'           => $type,
            'type_icon'      => $icons[$type] ?? '⚡',
            'location'       => $r['Barangay'] ?? $r['Location']['Address'] ?? 'Unknown',
            'latitude'       => $r['Location']['Latitude']  ?? null,
            'longitude'      => $r['Location']['Longitude'] ?? null,
            'status'         => $status,
            'severity'       => $priority === 'critical' ? 'critical' : ($priority === 'high' ? 'high' : 'medium'),
            'description'    => $r['Details']['message'] ?? $r['Details']['additionalInfo'] ?? '',
            'reported_at'    => $date,
            'user_name'      => $r['UserName'] ?? 'Unknown',
        ];
    });

    $today = now()->startOfDay();

    return view('dashboard', [
        'totalEmergencies'    => $mapped->count(),
        'activeEmergencies'   => $mapped->whereIn('status', ['active', 'pending'])->count(),
        'resolvedCount'       => $mapped->where('status', 'resolved')->count(),
        'criticalCount'       => $mapped->where('severity', 'critical')->count(),
        'criticalEmergencies' => $mapped->where('severity', 'critical')->take(3),
        'todayEmergencies'    => $mapped->filter(fn($r) => $r->reported_at->greaterThanOrEqualTo($today))->count(),
        'todayResolved'       => $mapped->where('status', 'resolved')->filter(fn($r) => $r->reported_at->greaterThanOrEqualTo($today))->count(),
        'avgResponseMinutes'  => null,
        'respondingNow'       => 0,
        'totalResponders'     => 0,
        'availableResponders' => 0,
        'onDutyCount'         => 0,
        'offDutyCount'        => 0,
        'respondersByUnit'    => collect([]),
        'resolutionRate'      => $mapped->count() > 0
                                    ? round(($mapped->where('status', 'resolved')->count() / $mapped->count()) * 100)
                                    : 0,
        'recentEmergencies'   => $mapped->sortByDesc('reported_at')->take(8)->values(),
        'byType'              => $mapped->groupBy('type')->map->count()->toArray(),
        'bySeverity'          => $mapped->groupBy('severity')->map->count()->toArray(),
        'mapIncidents'        => $mapped->filter(fn($e) => $e->latitude && $e->longitude)->map(fn($e) => ['title'=>$e->title,'type'=>$e->type,'status'=>$e->status,'severity'=>$e->severity,'location'=>$e->location,'latitude'=>$e->latitude,'longitude'=>$e->longitude,'label'=>$e->firebase_label,'id'=>$e->firebase_id,'reported'=>$e->reported_at->diffForHumans()])->values()->toArray(),
    ]);
})->name('dashboard');

// ── Emergencies (Firebase) ──────────────────────────────────────────────────
Route::prefix('emergencies')->name('emergencies.')->group(function () {
    Route::get('/',                            [EmergencyController::class, 'index'])->name('index');
    Route::get('/{label}/{reportId}',          [EmergencyController::class, 'show'])->name('show');
    Route::patch('/{label}/{reportId}/status', [EmergencyController::class, 'updateStatus'])->name('updateStatus');
});

// ── Responders ──────────────────────────────────────────────────────────────
Route::prefix('responders')->name('responders.')->group(function () {

    // List all responders
    Route::get('/', function () {
        $stats = [
            'total'      => 0,
            'available'  => 0,
            'on_duty'    => 0,
            'off_duty'   => 0,
            'responding' => 0,
        ];
        $responders = new LengthAwarePaginator([], 0, 15);
        return view('responders.index', compact('stats', 'responders'));
    })->name('index');

    // Show create form
    Route::get('/create', function () {
        return view('responders.create');
    })->name('create');

    // Store new responder (placeholder)
    Route::post('/', function (\Illuminate\Http\Request $request) {
        return redirect()->route('responders.index')->with('success', 'Responder added.');
    })->name('store');

    // Show single responder
    Route::get('/{id}', function ($id) {
        return view('responders.show', ['responder' => null, 'id' => $id]);
    })->name('show');

    // Show edit form
    Route::get('/{id}/edit', function ($id) {
        return view('responders.edit', ['responder' => null, 'id' => $id]);
    })->name('edit');

    // Update responder (placeholder)
    Route::put('/{id}', function (\Illuminate\Http\Request $request, $id) {
        return redirect()->route('responders.index')->with('success', 'Responder updated.');
    })->name('update');

    // Delete responder (placeholder)
    Route::delete('/{id}', function ($id) {
        return redirect()->route('responders.index')->with('success', 'Responder deleted.');
    })->name('destroy');

});

// ── Reports ─────────────────────────────────────────────────────────────────
Route::get('/reports', function () {
    return view('reports');
})->name('reports');

// ── Reports data API (called by the Generate button via fetch) ───────────────
Route::get('/reports/data', function (\Illuminate\Http\Request $request) {
    // Always return JSON — never let Laravel redirect to login or throw HTML
    try {
        $firebase = app(\App\Services\FirebaseService::class);
        $raw      = $firebase->getAllEmergencyReports();
        $all      = collect(is_array($raw) ? $raw : []);

        // ── Date filtering ────────────────────────────────────────────────────
        $from = $request->input('from')
            ? \Carbon\Carbon::parse($request->input('from'))->startOfDay()
            : now()->subDays(7)->startOfDay();

        $to = $request->input('to')
            ? \Carbon\Carbon::parse($request->input('to'))->endOfDay()
            : now()->endOfDay();

        $filtered = $all->filter(function ($r) use ($from, $to) {
            try {
                $date = \Carbon\Carbon::parse($r['CreatedAt'] ?? $r['Timestamp'] ?? null);
                return $date->between($from, $to);
            } catch (\Exception $e) {
                return false;
            }
        });

        // ── Map to unified shape ──────────────────────────────────────────────
        $mapped = $filtered->map(function ($r) {
            $type     = strtolower($r['EmergencyType'] ?? 'other');
            $status   = strtolower($r['Status']        ?? 'pending');
            $priority = strtolower($r['Priority']      ?? 'medium');
            try {
                $date = \Carbon\Carbon::parse($r['CreatedAt'] ?? now());
            } catch (\Exception $e) {
                $date = now();
            }
            return [
                'id'          => $r['ReportId']    ?? uniqid(),
                'label'       => $r['ReportLabel'] ?? 'other-report',
                'type'        => $type,
                'status'      => $status,
                'severity'    => $priority === 'critical' ? 'critical' : ($priority === 'high' ? 'high' : 'medium'),
                'barangay'    => $r['Barangay']    ?? 'Unknown',
                'user_name'   => $r['UserName']    ?? 'Unknown',
                'description' => $r['Details']['message'] ?? $r['Details']['additionalInfo'] ?? '',
                'latitude'    => $r['Location']['Latitude']  ?? null,
                'longitude'   => $r['Location']['Longitude'] ?? null,
                'created_at'  => $date->toDateTimeString(),
                'created_date'=> $date->toDateString(),
            ];
        })->values();

        // ── Aggregates ────────────────────────────────────────────────────────
        $total    = $mapped->count();
        $byType   = $mapped->groupBy('type')->map->count();
        $bySev    = $mapped->groupBy('severity')->map->count();
        $byStatus = $mapped->groupBy('status')->map->count();
        $byBarangay = $mapped->groupBy('barangay')->map->count()->sortDesc()->take(10);

        // Daily trend (grouped by date)
        $byDate = $mapped->groupBy('created_date')->map->count()->sortKeys();

        return response()->json([
            'success'    => true,
            'from'       => $from->toDateString(),
            'to'         => $to->toDateString(),
            'total'      => $total,
            'resolved'   => $mapped->where('status', 'resolved')->count(),
            'active'     => $mapped->whereIn('status', ['active','pending'])->count(),
            'critical'   => $mapped->where('severity', 'critical')->count(),
            'byType'     => $byType,
            'bySeverity' => $bySev,
            'byStatus'   => $byStatus,
            'byBarangay' => $byBarangay,
            'byDate'     => $byDate,
            'records'    => $mapped->take(100),
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'error'   => $e->getMessage(),
            'trace'   => config('app.debug') ? $e->getTraceAsString() : null,
        ], 500);
    }
})->name('reports.data');
