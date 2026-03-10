<?php

namespace App\Http\Controllers;

use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class EmergencyController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Map a raw Firebase report array into a stdClass
     * that matches what the Blade view expects.
     */
    private function mapReport(array $r): object
    {
        $type     = strtolower($r['EmergencyType'] ?? 'other');
        $status   = strtolower($r['Status'] ?? 'pending');
        $priority = strtolower($r['Priority'] ?? 'high');

        // Parse date
        try {
            $date = \Carbon\Carbon::parse($r['CreatedAt'] ?? $r['Timestamp'] ?? now());
        } catch (\Exception $e) {
            $date = now();
        }

        // Type icon map
        $icons = [
            'fire'     => '🔥',
            'flood'    => '🌊',
            'crime'    => '🚔',
            'medical'  => '🚑',
            'gas_leak' => '⚠️',
            'hostage'  => '🚨',
            'accident' => '🚗',
            'sos'      => '🆘',
            'other'    => '⚡',
        ];

        return (object) [
            'id'          => $r['firebase_id']    ?? $r['ReportId'] ?? uniqid(),
            'firebase_id' => $r['firebase_id']    ?? $r['ReportId'] ?? '',
            'firebase_label' => $r['firebase_label'] ?? $r['ReportLabel'] ?? '',
            'title'       => ucfirst($type) . ' Emergency — ' . ($r['Barangay'] ?? 'Unknown Location'),
            'type'        => $type,
            'type_icon'   => $icons[$type] ?? '⚡',
            'location'    => $r['Barangay'] ?? $r['Location']['Address'] ?? 'Unknown',
            'latitude'    => $r['Location']['Latitude']  ?? null,
            'longitude'   => $r['Location']['Longitude'] ?? null,
            'status'      => $status,
            'severity'    => $priority === 'critical' ? 'critical' : ($priority === 'high' ? 'high' : 'medium'),
            'description' => $r['Details']['message']
                          ?? $r['Details']['description']
                          ?? $r['Details']['additionalInfo']
                          ?? '',
            'reported_at' => $date,
            'user_id'     => $r['UserId']   ?? '',
            'user_name'   => $r['UserName'] ?? 'Unknown',
            'responders'  => collect([]), // Firebase has no responders yet
            'raw'         => $r,
        ];
    }

    /**
     * List all emergency reports from Firebase.
     */
    public function index(Request $request)
    {
        $raw = $this->firebase->getAllEmergencyReports();

        // Map to view-friendly objects
        $reports = collect($raw)->map(fn($r) => $this->mapReport($r));

        // Filters
        if ($request->filled('type')) {
            $reports = $reports->filter(fn($r) => $r->type === strtolower($request->type));
        }

        if ($request->filled('status')) {
            $reports = $reports->filter(fn($r) => $r->status === strtolower($request->status));
        }

        if ($request->filled('severity')) {
            $reports = $reports->filter(fn($r) => $r->severity === strtolower($request->severity));
        }

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $reports = $reports->filter(fn($r) =>
                str_contains(strtolower($r->title),    $search) ||
                str_contains(strtolower($r->location), $search) ||
                str_contains(strtolower($r->type),     $search)
            );
        }

        // Stats
        $all = collect($raw)->map(fn($r) => $this->mapReport($r));
        $stats = [
            'total'    => $all->count(),
            'active'   => $all->where('status', 'active')->count()
                        + $all->where('status', 'pending')->count(),
            'resolved' => $all->where('status', 'resolved')->count(),
            'critical' => $all->where('severity', 'critical')->count(),
        ];

        // Paginate
        $perPage     = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $items       = $reports->values()->slice(($currentPage - 1) * $perPage, $perPage);

        $emergencies = new LengthAwarePaginator(
            $items,
            $reports->count(),
            $perPage,
            $currentPage,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('emergencies.index', compact('emergencies', 'stats'));
    }

    /**
     * Show a single report.
     */
    public function show(string $label, string $reportId)
    {
        $report = $this->firebase->getReportById($label, $reportId);

        if (!$report) {
            abort(404, 'Report not found.');
        }

        $report['firebase_id']    = $reportId;
        $report['firebase_label'] = $label;
        $emergency = $this->mapReport($report);

        return view('emergencies.show', compact('emergency'));
    }

    /**
     * Update a report's status from the dashboard.
     */
    public function updateStatus(Request $request, string $label, string $reportId)
    {
        $request->validate([
            'status' => 'required|in:Pending,In Progress,Resolved',
        ]);

        $success = $this->firebase->updateReportStatus($label, $reportId, $request->status);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $success,
                'message' => $success ? 'Status updated.' : 'Failed to update status.',
            ]);
        }

        return back()->with(
            $success ? 'success' : 'error',
            $success ? 'Status updated successfully.' : 'Failed to update status.'
        );
    }

    /**
     * API endpoint: returns all reports as JSON.
     */
    public function apiIndex()
    {
        $reports = $this->firebase->getAllEmergencyReports();

        return response()->json([
            'success' => true,
            'data'    => array_values($reports),
            'total'   => count($reports),
        ]);
    }
}
