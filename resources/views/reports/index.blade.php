@extends('layouts.app')

@section('title', 'Reports')
@section('page-title', 'Reports')
@section('page-subtitle', 'Analytics and historical emergency data')

@push('styles')
<style>
/* ── Variables ─────────────────────────────────────────── */
:root {
    --r-red:      #e53935;
    --r-orange:   #f57c00;
    --r-green:    #27ae60;
    --r-blue:     #1565c0;
    --r-purple:   #7b1fa2;
    --r-teal:     #00897b;
    --r-card:     #ffffff;
    --r-border:   #e8ecf4;
    --r-bg:       #f4f6fb;
    --r-text:     #1a2035;
    --r-muted:    #7b8cb0;
    --r-shadow:   0 2px 16px rgba(26,32,53,0.08);
    --r-radius:   14px;
}

/* ── Stat Cards ─────────────────────────────────────────── */
.rpt-stat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}
.rpt-stat {
    background: var(--r-card);
    border-radius: var(--r-radius);
    border: 1px solid var(--r-border);
    padding: 22px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: var(--r-shadow);
    transition: transform .2s, box-shadow .2s;
    position: relative;
    overflow: hidden;
}
.rpt-stat::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 4px;
    height: 100%;
    border-radius: 14px 0 0 14px;
}
.rpt-stat.blue::before  { background: var(--r-blue); }
.rpt-stat.green::before { background: var(--r-green); }
.rpt-stat.red::before   { background: var(--r-red); }
.rpt-stat.orange::before{ background: var(--r-orange); }
.rpt-stat:hover { transform: translateY(-3px); box-shadow: 0 8px 28px rgba(26,32,53,0.13); }
.rpt-stat-label { font-size: 11px; font-weight: 700; color: var(--r-muted); text-transform: uppercase; letter-spacing: .6px; margin-bottom: 6px; }
.rpt-stat-value { font-size: 30px; font-weight: 800; color: var(--r-text); line-height: 1; margin-bottom: 4px; }
.rpt-stat-sub   { font-size: 12px; color: var(--r-muted); }
.rpt-stat-icon  { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
.rpt-stat.blue  .rpt-stat-icon { background: rgba(21,101,192,.1); color: var(--r-blue); }
.rpt-stat.green .rpt-stat-icon { background: rgba(39,174,96,.1);  color: var(--r-green); }
.rpt-stat.red   .rpt-stat-icon { background: rgba(229,57,53,.1);  color: var(--r-red); }
.rpt-stat.orange.rpt-stat-icon { background: rgba(245,124,0,.1);  color: var(--r-orange); }
.rpt-stat.orange .rpt-stat-icon{ background: rgba(245,124,0,.1);  color: var(--r-orange); }

/* ── Charts Row ─────────────────────────────────────────── */
.rpt-charts-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    margin-bottom: 28px;
}
.rpt-chart-card {
    background: var(--r-card);
    border-radius: var(--r-radius);
    border: 1px solid var(--r-border);
    padding: 22px;
    box-shadow: var(--r-shadow);
}
.rpt-chart-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--r-text);
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 8px;
}
.rpt-chart-title i { font-size: 15px; }

/* ── Main Table Card ────────────────────────────────────── */
.rpt-table-card {
    background: var(--r-card);
    border-radius: var(--r-radius);
    border: 1px solid var(--r-border);
    box-shadow: var(--r-shadow);
    overflow: hidden;
    margin-bottom: 28px;
}
.rpt-table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px 24px 16px;
    border-bottom: 1px solid var(--r-border);
}
.rpt-table-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--r-text);
    display: flex;
    align-items: center;
    gap: 8px;
}
.rpt-table-title i { color: var(--r-blue); }
.rpt-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 20px;
    background: rgba(21,101,192,.1);
    color: var(--r-blue);
}

/* ── Table ──────────────────────────────────────────────── */
.rpt-table { width: 100%; border-collapse: collapse; }
.rpt-table thead tr {
    background: #f8fafd;
    border-bottom: 2px solid var(--r-border);
}
.rpt-table thead th {
    padding: 12px 20px;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .6px;
    color: var(--r-muted);
    white-space: nowrap;
    text-align: left;
}
.rpt-table tbody tr {
    border-bottom: 1px solid #f0f3fa;
    transition: background .15s;
}
.rpt-table tbody tr:last-child { border-bottom: none; }
.rpt-table tbody tr:hover { background: #f8fafd; }
.rpt-table tbody td {
    padding: 14px 20px;
    font-size: 13px;
    color: var(--r-text);
    vertical-align: middle;
}

/* ── Type Pill ──────────────────────────────────────────── */
.type-pill {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    background: #f0f3fa;
    color: var(--r-text);
    white-space: nowrap;
}
.type-emoji { font-size: 14px; }

/* ── Count Badge ────────────────────────────────────────── */
.count-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 28px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 800;
    background: rgba(21,101,192,.08);
    color: var(--r-blue);
    padding: 0 10px;
}

/* ── Percent ────────────────────────────────────────────── */
.pct-text {
    font-size: 12px;
    font-weight: 700;
    color: var(--r-muted);
    min-width: 36px;
    display: inline-block;
}

/* ── Progress Bar ───────────────────────────────────────── */
.progress-wrap {
    display: flex;
    align-items: center;
    gap: 10px;
}
.progress-track {
    flex: 1;
    height: 7px;
    background: #eef1f8;
    border-radius: 99px;
    overflow: hidden;
    min-width: 80px;
}
.progress-fill {
    height: 100%;
    border-radius: 99px;
    transition: width .6s cubic-bezier(.4,0,.2,1);
}

/* ── Rank Badge ─────────────────────────────────────────── */
.rank-badge {
    width: 26px; height: 26px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 800;
    background: #f0f3fa;
    color: var(--r-muted);
}
.rank-badge.gold   { background: #fff8e1; color: #f9a825; }
.rank-badge.silver { background: #f5f5f5; color: #757575; }
.rank-badge.bronze { background: #fbe9e7; color: #bf360c; }

/* ── Severity chips ─────────────────────────────────────── */
.sev-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.sev-item {
    background: #f8fafd;
    border-radius: 10px;
    padding: 12px 14px;
    border: 1px solid var(--r-border);
}
.sev-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .5px; margin-bottom: 4px; }
.sev-val   { font-size: 22px; font-weight: 800; color: var(--r-text); }
.sev-item.low      .sev-label { color: var(--r-green); }
.sev-item.medium   .sev-label { color: #f9a825; }
.sev-item.high     .sev-label { color: var(--r-orange); }
.sev-item.critical .sev-label { color: var(--r-red); }

/* ── Responsive ─────────────────────────────────────────── */
@media (max-width: 991px) {
    .rpt-stat-grid   { grid-template-columns: repeat(2,1fr); }
    .rpt-charts-grid { grid-template-columns: 1fr; }
}
@media (max-width: 575px) {
    .rpt-stat-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

@php
    $totalEmergencies = \App\Models\Emergency::count();
    $activeEmergencies = \App\Models\Emergency::where('status','active')->count();
    $resolved         = \App\Models\Emergency::where('status','resolved')->count();
    $resolutionRate   = $totalEmergencies > 0 ? round(($resolved / $totalEmergencies) * 100) : 0;
    $byType           = \App\Models\Emergency::selectRaw('type, count(*) as count')->groupBy('type')->orderByDesc('count')->pluck('count','type');
    $bySeverity       = \App\Models\Emergency::selectRaw('severity, count(*) as count')->groupBy('severity')->pluck('count','severity');
    $byStatus         = \App\Models\Emergency::selectRaw('status, count(*) as count')->groupBy('status')->pluck('count','status');

    // Avg response time
    $avgMins = \App\Models\Emergency::whereNotNull('reported_at')
        ->whereNotNull('resolved_at')
        ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, reported_at, resolved_at)) as avg_mins')
        ->value('avg_mins');
    $avgResponseTime = $avgMins ? round($avgMins) . ' min' : 'N/A';

    $typeIcons = [
        'fire'       => ['emoji'=>'🔥','color'=>'#e53935','bg'=>'rgba(229,57,53,.1)'],
        'flood'      => ['emoji'=>'🌊','color'=>'#1565c0','bg'=>'rgba(21,101,192,.1)'],
        'crime'      => ['emoji'=>'🚔','color'=>'#37474f','bg'=>'rgba(55,71,79,.1)'],
        'medical'    => ['emoji'=>'🚑','color'=>'#27ae60','bg'=>'rgba(39,174,96,.1)'],
        'gas_leak'   => ['emoji'=>'⚠️','color'=>'#f57c00','bg'=>'rgba(245,124,0,.1)'],
        'hostage'    => ['emoji'=>'🚨','color'=>'#b71c1c','bg'=>'rgba(183,28,28,.1)'],
        'accident'   => ['emoji'=>'🚗','color'=>'#6a1b9a','bg'=>'rgba(106,27,154,.1)'],
        'earthquake' => ['emoji'=>'🌍','color'=>'#4e342e','bg'=>'rgba(78,52,46,.1)'],
    ];
    $sevColors = [
        'low'      => '#27ae60',
        'medium'   => '#f9a825',
        'high'     => '#f57c00',
        'critical' => '#e53935',
    ];
    $barColors = ['#e53935','#f57c00','#1565c0','#27ae60','#7b1fa2','#00897b','#f9a825','#37474f'];
@endphp

{{-- ── Stat Cards ── --}}
<div class="rpt-stat-grid">
    <div class="rpt-stat blue">
        <div>
            <div class="rpt-stat-label">Total Incidents</div>
            <div class="rpt-stat-value">{{ $totalEmergencies }}</div>
            <div class="rpt-stat-sub">All time records</div>
        </div>
        <div class="rpt-stat-icon"><i class="bi bi-clipboard2-data-fill"></i></div>
    </div>
    <div class="rpt-stat green">
        <div>
            <div class="rpt-stat-label">Resolution Rate</div>
            <div class="rpt-stat-value" style="color:var(--r-green)">{{ $resolutionRate }}%</div>
            <div class="rpt-stat-sub">{{ $resolved }} resolved</div>
        </div>
        <div class="rpt-stat-icon"><i class="bi bi-graph-up-arrow"></i></div>
    </div>
    <div class="rpt-stat red">
        <div>
            <div class="rpt-stat-label">Active Cases</div>
            <div class="rpt-stat-value" style="color:var(--r-red)">{{ $activeEmergencies }}</div>
            <div class="rpt-stat-sub">Currently in progress</div>
        </div>
        <div class="rpt-stat-icon"><i class="bi bi-lightning-charge-fill"></i></div>
    </div>
    <div class="rpt-stat orange">
        <div>
            <div class="rpt-stat-label">Avg. Response</div>
            <div class="rpt-stat-value" style="font-size:24px;color:var(--r-orange)">{{ $avgResponseTime }}</div>
            <div class="rpt-stat-sub">Time to resolve</div>
        </div>
        <div class="rpt-stat-icon"><i class="bi bi-clock-history"></i></div>
    </div>
</div>

{{-- ── Charts ── --}}
<div class="rpt-charts-grid">
    <div class="rpt-chart-card">
        <div class="rpt-chart-title"><i class="bi bi-pie-chart-fill text-warning"></i> By Status</div>
        <canvas id="statusChart" height="200"></canvas>
    </div>
    <div class="rpt-chart-card">
        <div class="rpt-chart-title"><i class="bi bi-bar-chart-fill text-primary"></i> By Severity</div>
        <canvas id="sevChart" height="200"></canvas>
    </div>
    <div class="rpt-chart-card">
        <div class="rpt-chart-title"><i class="bi bi-donut text-success"></i> By Type</div>
        <canvas id="typeChart2" height="200"></canvas>
    </div>
</div>

{{-- ── Severity Quick Stats ── --}}
<div class="rpt-table-card mb-4" style="padding:22px 24px;">
    <div class="rpt-table-title mb-3"><i class="bi bi-shield-exclamation"></i> Severity Breakdown</div>
    <div class="sev-grid">
        @foreach(['low','medium','high','critical'] as $sev)
        <div class="sev-item {{ $sev }}">
            <div class="sev-label">{{ ucfirst($sev) }}</div>
            <div class="sev-val">{{ $bySeverity[$sev] ?? 0 }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- ── Incident Breakdown Table ── --}}
<div class="rpt-table-card">
    <div class="rpt-table-header">
        <div class="rpt-table-title">
            <i class="bi bi-table"></i>
            Incident Breakdown by Type
        </div>
        <span class="rpt-badge">{{ $byType->count() }} types</span>
    </div>

    <div class="table-responsive">
        <table class="rpt-table">
            <thead>
                <tr>
                    <th style="width:50px">#</th>
                    <th>Incident Type</th>
                    <th>Total</th>
                    <th>Share</th>
                    <th style="min-width:200px">Distribution</th>
                </tr>
            </thead>
            <tbody>
                @foreach($byType as $type => $count)
                @php
                    $pct      = $totalEmergencies > 0 ? round(($count / $totalEmergencies) * 100) : 0;
                    $meta     = $typeIcons[$type] ?? ['emoji'=>'⚡','color'=>'#607d8b','bg'=>'rgba(96,125,139,.1)'];
                    $rankClass= $loop->index === 0 ? 'gold' : ($loop->index === 1 ? 'silver' : ($loop->index === 2 ? 'bronze' : ''));
                    $barColor = $barColors[$loop->index % count($barColors)];
                @endphp
                <tr>
                    <td>
                        <span class="rank-badge {{ $rankClass }}">{{ $loop->iteration }}</span>
                    </td>
                    <td>
                        <span class="type-pill" style="background:{{ $meta['bg'] }}; color:{{ $meta['color'] }}">
                            <span class="type-emoji">{{ $meta['emoji'] }}</span>
                            {{ ucfirst(str_replace('_',' ',$type)) }}
                        </span>
                    </td>
                    <td>
                        <span class="count-badge">{{ $count }}</span>
                    </td>
                    <td>
                        <span style="font-size:13px; font-weight:700; color:{{ $meta['color'] }}">{{ $pct }}%</span>
                    </td>
                    <td>
                        <div class="progress-wrap">
                            <div class="progress-track">
                                <div class="progress-fill" style="width:{{ $pct }}%; background:{{ $barColor }};"></div>
                            </div>
                            <span class="pct-text">{{ $pct }}%</span>
                        </div>
                    </td>
                </tr>
                @endforeach

                @if($byType->isEmpty())
                <tr>
                    <td colspan="5" style="text-align:center; padding:40px; color:var(--r-muted);">
                        <i class="bi bi-inbox" style="font-size:28px; display:block; margin-bottom:8px;"></i>
                        No incident data available yet.
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    {{-- Table Footer Summary ──────────────────────────── --}}
    @if($byType->isNotEmpty())
    <div style="padding:14px 24px; background:#f8fafd; border-top:1px solid var(--r-border); display:flex; align-items:center; justify-content:space-between;">
        <span style="font-size:12px; color:var(--r-muted);">
            Showing all {{ $byType->count() }} incident {{ Str::plural('type', $byType->count()) }}
        </span>
        <span style="font-size:12px; font-weight:700; color:var(--r-text);">
            Total: {{ $totalEmergencies }} {{ Str::plural('incident', $totalEmergencies) }}
        </span>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const gridColor = 'rgba(0,0,0,0.05)';

    // ── Status Pie ──────────────────────────────────────────
    const statusData   = @json($byStatus);
    const statusColors = { active:'#e53935', resolved:'#27ae60', pending:'#f39c12' };
    new Chart(document.getElementById('statusChart'), {
        type: 'pie',
        data: {
            labels: Object.keys(statusData).map(k => k.charAt(0).toUpperCase() + k.slice(1)),
            datasets: [{
                data: Object.values(statusData),
                backgroundColor: Object.keys(statusData).map(k => statusColors[k] || '#607d8b'),
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { position:'bottom', labels:{ font:{size:12}, padding:14, usePointStyle:true } }
            }
        }
    });

    // ── Severity Bar ────────────────────────────────────────
    const sevData   = @json($bySeverity);
    const sevOrder  = ['low','medium','high','critical'];
    const sevColors = { low:'#27ae60', medium:'#f9a825', high:'#f57c00', critical:'#e53935' };
    new Chart(document.getElementById('sevChart'), {
        type: 'bar',
        data: {
            labels: sevOrder.map(k => k.charAt(0).toUpperCase() + k.slice(1)),
            datasets: [{
                data: sevOrder.map(k => sevData[k] || 0),
                backgroundColor: sevOrder.map(k => sevColors[k]),
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend:{ display:false } },
            scales: {
                y: { beginAtZero:true, ticks:{ stepSize:1, font:{size:11} }, grid:{ color:gridColor } },
                x: { grid:{ display:false }, ticks:{ font:{size:11} } }
            }
        }
    });

    // ── Type Doughnut ───────────────────────────────────────
    const typeData   = @json($byType);
    const typeColors = ['#e53935','#f57c00','#1565c0','#27ae60','#7b1fa2','#00897b','#f9a825','#37474f'];
    new Chart(document.getElementById('typeChart2'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(typeData).map(k => k.replace('_',' ').replace(/\b\w/g, l => l.toUpperCase())),
            datasets: [{
                data: Object.values(typeData),
                backgroundColor: typeColors,
                borderWidth: 3,
                borderColor: '#fff',
                hoverOffset: 6,
            }]
        },
        options: {
            responsive: true,
            cutout: '55%',
            plugins: {
                legend: { position:'bottom', labels:{ font:{size:11}, padding:10, usePointStyle:true } }
            }
        }
    });

});
</script>
@endpush
