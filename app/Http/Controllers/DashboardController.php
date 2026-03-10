<?php

namespace App\Http\Controllers;

use App\Models\Emergency;
use App\Models\Responder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        // Detect which timestamp columns actually exist
        $hasReportedAt = Schema::hasColumn('emergencies', 'reported_at');
        $hasResolvedAt = Schema::hasColumn('emergencies', 'resolved_at');
        $orderCol      = $hasReportedAt ? 'reported_at' : 'created_at';
        $dateCol       = $hasReportedAt ? 'reported_at' : 'created_at';

        // ── Emergency stats ──────────────────────────────────────────────
        $totalEmergencies  = Emergency::count();
        $activeEmergencies = Emergency::where('status', '!=', 'resolved')->count();
        $resolvedCount     = Emergency::where('status', 'resolved')->count();
        $criticalCount     = Emergency::where('severity', 'critical')
                                ->where('status', '!=', 'resolved')->count();

        $criticalEmergencies = Emergency::where('severity', 'critical')
                                ->where('status', '!=', 'resolved')
                                ->latest($orderCol)
                                ->get();

        $resolutionRate = $totalEmergencies > 0
                          ? round(($resolvedCount / $totalEmergencies) * 100)
                          : 0;

        // ── Recent emergencies (last 8) ──────────────────────────────────
        $recentEmergencies = Emergency::with('responders')
                                ->latest($orderCol)
                                ->take(8)
                                ->get();

        // ── Responder stats ──────────────────────────────────────────────
        $totalResponders     = Responder::count();
        $availableResponders = Responder::where('status', 'available')->count();
        $onDutyCount         = Responder::where('status', 'on_duty')->count();
        $respondingNow       = Responder::where('status', 'responding')->count();
        $offDutyCount        = Responder::where('status', 'off_duty')->count();

        // ── Responders by unit ───────────────────────────────────────────
        $respondersByUnit = Responder::selectRaw('unit, count(*) as total,
                SUM(CASE WHEN status = "available" THEN 1 ELSE 0 END) as available_count')
            ->groupBy('unit')
            ->get()
            ->keyBy('unit');

        // ── Chart data ───────────────────────────────────────────────────
        $byType     = Emergency::selectRaw('type, count(*) as count')
                        ->groupBy('type')
                        ->pluck('count', 'type');

        $bySeverity = Emergency::selectRaw('severity, count(*) as count')
                        ->groupBy('severity')
                        ->pluck('count', 'severity');

        // ── Today's stats ────────────────────────────────────────────────
        $todayEmergencies = Emergency::whereDate($dateCol, today())->count();
        $todayResolved    = Emergency::whereDate($dateCol, today())
                                ->where('status', 'resolved')->count();

        // ── Avg response time (only if both columns exist) ───────────────
        $avgResponseMinutes = null;
        if ($hasReportedAt && $hasResolvedAt) {
            $avg = Emergency::whereNotNull('resolved_at')
                ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, reported_at, resolved_at)) as avg_min')
                ->value('avg_min');
            $avgResponseMinutes = $avg ? round($avg) : null;
        }

        return view('dashboard', compact(
            'totalEmergencies',
            'activeEmergencies',
            'resolvedCount',
            'criticalCount',
            'criticalEmergencies',
            'resolutionRate',
            'recentEmergencies',
            'totalResponders',
            'availableResponders',
            'onDutyCount',
            'respondingNow',
            'offDutyCount',
            'respondersByUnit',
            'byType',
            'bySeverity',
            'todayEmergencies',
            'todayResolved',
            'avgResponseMinutes',
        ));
    }
}
