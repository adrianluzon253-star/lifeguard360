<?php

namespace App\Http\Controllers;

use App\Models\Emergency;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index()
    {
        return view('reports');
    }

    public function getEmergencyReport(Request $request)
    {
        $dateFrom = $request->input('date_from');
        $dateTo = $request->input('date_to');

        $baseQuery = function () use ($dateFrom, $dateTo) {
            return Emergency::whereBetween('reported_at', [
                $dateFrom . ' 00:00:00',
                $dateTo   . ' 23:59:59',
            ]);
        };

        $totalInRange    = $baseQuery()->count();
        $resolvedInRange = $baseQuery()->where('status', 'resolved')->count();
        $criticalInRange = $baseQuery()->where('severity', 'critical')->count();
        $resolutionRate  = $totalInRange > 0 ? round(($resolvedInRange / $totalInRange) * 100) : 0;

        $avgResponseTime = $baseQuery()
            ->whereNotNull('resolved_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, reported_at, resolved_at)) as avg_minutes')
            ->value('avg_minutes');
        $avgResponseTime = $avgResponseTime ? round($avgResponseTime) : null;

        $monthly = Emergency::selectRaw("DATE_FORMAT(reported_at, '%Y-%m') as month, count(*) as count")
            ->whereBetween('reported_at', [
                $dateFrom . ' 00:00:00',
                $dateTo   . ' 23:59:59',
            ])
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return response()->json([
            'totalInRange'    => $totalInRange,
            'resolvedInRange' => $resolvedInRange,
            'criticalInRange' => $criticalInRange,
            'resolutionRate'  => $resolutionRate,
            'avgResponseTime' => $avgResponseTime,
            'monthly'         => $monthly,
        ]);
    }
}
