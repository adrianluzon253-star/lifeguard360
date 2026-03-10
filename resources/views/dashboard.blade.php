@extends('layouts.app')

@section('title', 'Command Dashboard')
@section('page-title', 'Command Dashboard')
@section('page-subtitle', 'Real-time Emergency Operations Overview')

@section('page-actions')
<div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
    <div style="display:flex;align-items:center;gap:7px;background:#f0fdf4;border:1.5px solid #bbf7d0;padding:7px 14px;border-radius:20px;">
        <span style="width:9px;height:9px;background:#22c55e;border-radius:50%;display:inline-block;animation:pulse-green 2s infinite;flex-shrink:0;"></span>
        <span style="font-size:12px;font-weight:700;color:#15803d;">System Online</span>
    </div>
    <div style="width:1px;height:22px;background:var(--border-color);"></div>
    <div style="display:flex;align-items:center;gap:7px;background:var(--bg-card);border:1.5px solid var(--border-color);padding:7px 14px;border-radius:20px;box-shadow:0 1px 4px rgba(0,0,0,0.05);">
        <i class="bi bi-calendar3" style="color:var(--text-muted);font-size:13px;"></i>
        <span id="header-date" style="font-size:12px;font-weight:600;color:var(--text-secondary);"></span>
        <div style="width:1px;height:14px;background:var(--border-color);"></div>
        <i class="bi bi-clock" style="color:var(--text-muted);font-size:13px;"></i>
        <span id="header-clock" style="font-size:12px;font-weight:700;color:var(--text-primary);font-variant-numeric:tabular-nums;letter-spacing:0.3px;"></span>
    </div>
</div>
@endsection

@section('content')

{{-- ══ REAL-TIME TOAST CONTAINER ════════════════════════════════════════ --}}
<div id="rt-toast-container" style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;"></div>

{{-- ══ CRITICAL BANNER ═══════════════════════════════════════════════════ --}}
@if($criticalCount > 0)
<div class="db-banner db-banner--critical anim-slide-down" role="alert" aria-live="assertive">
    <div style="position:absolute;top:0;left:-100%;width:60%;height:100%;background:linear-gradient(90deg,transparent,rgba(255,255,255,0.07),transparent);animation:shimmer 3.5s infinite;pointer-events:none;"></div>
    <div style="display:flex;align-items:center;gap:14px;position:relative;">
        <div class="db-banner-pulse"><i class="bi bi-exclamation-triangle-fill" style="color:white;font-size:17px;"></i></div>
        <div>
            <div style="color:white;font-weight:800;font-size:13px;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:3px;">⚠ &nbsp;{{ $criticalCount }} Critical {{ $criticalCount === 1 ? 'Emergency' : 'Emergencies' }} Active</div>
            <div style="color:rgba(255,255,255,0.85);font-size:12px;">
                {{ $criticalEmergencies->map(fn($e) => $e->title)->take(3)->join('  ·  ') }}
            </div>
        </div>
    </div>
    <a href="{{ route('emergencies.index') }}" class="db-banner-btn">View Now →</a>
</div>
@else
<div class="db-banner db-banner--safe anim-slide-down" role="status">
    <i class="bi bi-shield-check-fill" style="color:white;font-size:20px;"></i>
    <div>
        <div style="color:white;font-weight:700;font-size:13px;">All Clear — No Critical Emergencies</div>
        <div style="color:rgba(255,255,255,0.7);font-size:12px;">Monitoring {{ $activeEmergencies }} active incident{{ $activeEmergencies !== 1 ? 's' : '' }}</div>
    </div>
</div>
@endif

{{-- ══ TODAY STRIP ════════════════════════════════════════════════════════ --}}
<div class="db-today-strip anim-fade" style="animation-delay:.05s;">
    <div class="db-today-item">
        <i class="bi bi-calendar-day" style="color:#f93b1d;"></i>
        <span>Today: <strong>{{ $todayEmergencies }}</strong> reported</span>
    </div>
    <div class="db-today-divider"></div>
    <div class="db-today-item">
        <i class="bi bi-check2-circle" style="color:#27ae60;"></i>
        <span><strong>{{ $todayResolved }}</strong> resolved today</span>
    </div>
    <div class="db-today-divider"></div>
    <div class="db-today-item">
        <i class="bi bi-stopwatch" style="color:#1976d2;"></i>
        <span>Avg resolution: <strong>—</strong></span>
    </div>
    <div class="db-today-divider"></div>
    <div class="db-today-item">
        <i class="bi bi-person-check" style="color:#f57c00;"></i>
        <span><strong>{{ $respondingNow }}</strong> responding now</span>
    </div>
</div>

{{-- ══ KPI CARDS ══════════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-3">
    @php
    $kpis = [
        ['label'=>'Total Incidents',  'value'=>$totalEmergencies,  'sub'=>'All time records',       'icon'=>'bi-clipboard2-data-fill',    'ibg'=>'#e3f2fd','ic'=>'#1976d2','vc'=>'var(--text-primary)','accent'=>'#1976d2','delay'=>'0s'],
        ['label'=>'Active',           'value'=>$activeEmergencies, 'sub'=>'In progress now',        'icon'=>'bi-lightning-charge-fill',   'ibg'=>'#fce4ec','ic'=>'#e53935','vc'=>'#f93b1d',           'accent'=>'#f93b1d','delay'=>'.07s'],
        ['label'=>'Resolved',         'value'=>$resolvedCount,     'sub'=>$resolutionRate.'% rate', 'icon'=>'bi-check-circle-fill',       'ibg'=>'#e8f5e9','ic'=>'#27ae60','vc'=>'#27ae60',           'accent'=>'#27ae60','delay'=>'.14s'],
        ['label'=>'Critical Alerts',  'value'=>$criticalCount,     'sub'=>'Needs immediate action', 'icon'=>'bi-exclamation-octagon-fill','ibg'=>'#fff3e0','ic'=>'#f57c00','vc'=>'#f57c00',           'accent'=>'#f57c00','delay'=>'.21s'],
    ];
    @endphp
    @foreach($kpis as $kpi)
    <div class="col-lg-3 col-sm-6">
        <div class="db-kpi-card anim-fade" style="animation-delay:{{ $kpi['delay'] }};">
            <div style="position:absolute;bottom:0;left:0;right:0;height:3px;background:{{ $kpi['accent'] }};border-radius:0 0 14px 14px;opacity:.6;"></div>
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:14px;">
                <div style="width:44px;height:44px;background:{{ $kpi['ibg'] }};border-radius:12px;display:flex;align-items:center;justify-content:center;">
                    <i class="bi {{ $kpi['icon'] }}" style="font-size:20px;color:{{ $kpi['ic'] }};"></i>
                </div>
                <span style="font-size:10px;background:{{ $kpi['ibg'] }};color:{{ $kpi['ic'] }};padding:3px 9px;border-radius:20px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;">LIVE</span>
            </div>
            <div class="db-kpi-value count-up" data-target="{{ $kpi['value'] }}" style="color:{{ $kpi['vc'] }};">0</div>
            <div class="db-kpi-label">{{ $kpi['label'] }}</div>
            <div class="db-kpi-sub">{{ $kpi['sub'] }}</div>
        </div>
    </div>
    @endforeach
</div>

{{-- ══ LIVE INCIDENT MAP ══════════════════════════════════════════════════ --}}
<div class="db-card anim-fade" style="animation-delay:.28s;padding:0;margin-bottom:18px;overflow:hidden;">
    <div class="db-card-header" style="padding:16px 20px;border-bottom:1px solid var(--border-color);">
        <div class="db-card-icon" style="background:#e3f2fd;"><i class="bi bi-map-fill" style="color:#1976d2;"></i></div>
        <div>
            <div class="db-card-title">Live Incident Map</div>
            <div class="db-card-sub">Real-time emergency locations</div>
        </div>
        <div style="margin-left:auto;display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            {{-- Map type toggle --}}
            <div style="display:flex;border:1.5px solid var(--border-color);border-radius:8px;overflow:hidden;">
                <button id="btn-roadmap"
                    onclick="setMapType('roadmap')"
                    style="padding:5px 14px;font-size:11px;font-weight:700;background:#f93b1d;color:white;border:none;cursor:pointer;transition:background .15s;">
                    🗺 Map
                </button>
                <button id="btn-satellite"
                    onclick="setMapType('satellite')"
                    style="padding:5px 14px;font-size:11px;font-weight:700;background:var(--bg-card);color:var(--text-secondary);border:none;border-left:1.5px solid var(--border-color);cursor:pointer;transition:background .15s;">
                    🛰 Satellite
                </button>
                <button id="btn-hybrid"
                    onclick="setMapType('hybrid')"
                    style="padding:5px 14px;font-size:11px;font-weight:700;background:var(--bg-card);color:var(--text-secondary);border:none;border-left:1.5px solid var(--border-color);cursor:pointer;transition:background .15s;">
                    🔀 Hybrid
                </button>
            </div>
            {{-- Legend --}}
            @foreach([['🔥','Fire','#e53935'],['🌊','Flood','#1976d2'],['🚔','Crime','#6d4c41'],['🚑','Medical','#e91e63'],['🚗','Accident','#f57c00'],['🆘','SOS','#c62828'],['⚡','Other','#9098b1']] as [$ico,$lbl,$col])
            <span style="display:inline-flex;align-items:center;gap:4px;font-size:11px;color:var(--text-muted);">
                <span style="width:10px;height:10px;background:{{ $col }};border-radius:50%;display:inline-block;"></span>{{ $lbl }}
            </span>
            @endforeach
        </div>
    </div>
    <div id="dashboard-map" style="height:420px;width:100%;background:#e8eaf6;"></div>
</div>

{{-- ══ RESOLUTION RING + CHARTS ═══════════════════════════════════════════ --}}
<div class="row g-3 mb-3">

    <div class="col-lg-4">
        <div class="db-card anim-fade" style="animation-delay:.35s;padding:24px;display:flex;flex-direction:column;align-items:center;text-align:center;height:100%;">
            <div class="db-card-header" style="width:100%;margin-bottom:20px;justify-content:center;">
                <div class="db-card-icon" style="background:#e8f5e9;"><i class="bi bi-graph-up-arrow" style="color:#27ae60;"></i></div>
                <div><div class="db-card-title">Resolution Rate</div><div class="db-card-sub">Overall performance</div></div>
            </div>
            @php
                $safeRate  = $resolutionRate ?? 0;
                $circ      = 376.99;
                $resolved  = round(($safeRate / 100) * $circ);
                $remaining = round(((100 - $safeRate) / 100) * $circ);
                $offset    = -$resolved + 94.25;
            @endphp
            <div style="position:relative;width:150px;height:150px;margin-bottom:20px;">
                <svg width="150" height="150" viewBox="0 0 150 150">
                    <circle cx="75" cy="75" r="60" fill="none" stroke="var(--bg-muted)" stroke-width="12"/>
                    <circle cx="75" cy="75" r="60" fill="none" stroke="#27ae60" stroke-width="12"
                            stroke-dasharray="{{ $resolved }} {{ $circ }}"
                            stroke-dashoffset="94.25" stroke-linecap="round"/>
                    <circle cx="75" cy="75" r="60" fill="none" stroke="#f93b1d" stroke-width="12"
                            stroke-dasharray="{{ $remaining }} {{ $circ }}"
                            stroke-dashoffset="{{ $offset }}"
                            stroke-linecap="round" opacity=".3"/>
                </svg>
                <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;">
                    <div style="font-size:32px;font-weight:900;color:#27ae60;line-height:1;">{{ $safeRate }}%</div>
                    <div style="font-size:10px;color:var(--text-muted);font-weight:700;text-transform:uppercase;letter-spacing:.5px;">Resolved</div>
                </div>
            </div>
            <div style="display:flex;gap:16px;justify-content:center;width:100%;">
                <div><div style="font-size:20px;font-weight:800;color:#27ae60;">{{ $resolvedCount }}</div><div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase;">Resolved</div></div>
                <div style="width:1px;background:var(--border-color);"></div>
                <div><div style="font-size:20px;font-weight:800;color:#f93b1d;">{{ $activeEmergencies }}</div><div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase;">Active</div></div>
                <div style="width:1px;background:var(--border-color);"></div>
                <div><div style="font-size:20px;font-weight:800;color:var(--text-primary);">{{ $totalEmergencies }}</div><div style="font-size:10px;color:var(--text-muted);font-weight:600;text-transform:uppercase;">Total</div></div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="db-card anim-fade" style="animation-delay:.42s;padding:24px;height:100%;">
            <div class="db-card-header" style="margin-bottom:16px;">
                <div class="db-card-icon" style="background:#fff8e1;"><i class="bi bi-pie-chart-fill" style="color:#f39c12;"></i></div>
                <div><div class="db-card-title">By Type</div><div class="db-card-sub">Incident distribution</div></div>
            </div>
            <canvas id="typeChart" height="220"></canvas>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="db-card anim-fade" style="animation-delay:.49s;padding:24px;height:100%;">
            <div class="db-card-header" style="margin-bottom:16px;">
                <div class="db-card-icon" style="background:#fce4ec;"><i class="bi bi-bar-chart-fill" style="color:#c62828;"></i></div>
                <div><div class="db-card-title">By Severity</div><div class="db-card-sub">Urgency breakdown</div></div>
            </div>
            <canvas id="severityChart" height="220"></canvas>
        </div>
    </div>

</div>

{{-- ══ RECENT FEED ════════════════════════════════════════════════════════ --}}
<div class="db-card anim-fade" style="animation-delay:.56s;padding:0;margin-bottom:24px;">
    <div class="db-card-header" style="padding:18px 20px;border-bottom:1px solid var(--border-color);">
        <div class="db-card-icon" style="background:#e8eaf6;"><i class="bi bi-activity" style="color:#3949ab;"></i></div>
        <div><div class="db-card-title">Recent Activity</div><div class="db-card-sub">Latest incidents</div></div>
        <a href="{{ route('emergencies.index') }}" class="db-card-link">View All →</a>
    </div>
    <div style="overflow-x:auto;">
        @forelse($recentEmergencies as $em)
        @php
            $typeIcons  = ['fire'=>'🔥','flood'=>'🌊','crime'=>'🚔','medical'=>'🚑','gas_leak'=>'⚠️','hostage'=>'🚨','accident'=>'🚗','sos'=>'🆘','other'=>'⚡'];
            $sevColors2 = ['critical'=>'#c62828','high'=>'#f57c00','medium'=>'#f9a825','low'=>'#388e3c'];
            $stColors   = ['active'=>'#f57c00','pending'=>'#f9a825','resolved'=>'#27ae60'];
            $ic  = $typeIcons[$em->type]      ?? '⚡';
            $sc  = $sevColors2[$em->severity] ?? '#9098b1';
            $stc = $stColors[$em->status]     ?? '#9098b1';
        @endphp
        <a href="{{ route('emergencies.show', [$em->firebase_label, $em->firebase_id]) }}" class="db-feed-item">
            <div style="width:36px;height:36px;border-radius:10px;background:{{ $sc }}22;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">{{ $ic }}</div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:12px;font-weight:700;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $em->title }}</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:1px;">📍 {{ $em->location }}</div>
            </div>
            <div style="text-align:right;flex-shrink:0;">
                <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:12px;font-size:10px;font-weight:700;background:{{ $stc }}22;color:{{ $stc }};">
                    <span style="width:6px;height:6px;border-radius:50%;background:{{ $stc }};display:inline-block;{{ $em->status==='active' ? 'animation:pulse-dot 1.5s infinite;' : '' }}"></span>
                    {{ ucfirst($em->status) }}
                </span>
                <div style="font-size:10px;color:var(--text-muted);margin-top:3px;white-space:nowrap;">{{ $em->reported_at->diffForHumans(null, true) }}</div>
            </div>
        </a>
        @empty
        <div style="padding:40px 20px;text-align:center;color:var(--text-muted);">
            <div style="font-size:32px;margin-bottom:8px;">📭</div>
            <div style="font-size:13px;font-weight:600;">No incidents yet</div>
        </div>
        @endforelse
    </div>
</div>

{{-- ══ QUICK ACTIONS ══════════════════════════════════════════════════════ --}}
<div class="db-card anim-fade" style="animation-delay:.63s;padding:18px 24px;margin-bottom:24px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
        <div style="display:flex;align-items:center;gap:10px;">
            <div class="db-card-icon" style="background:#fce4ec;"><i class="bi bi-lightning-fill" style="color:#f93b1d;"></i></div>
            <div><div class="db-card-title">Quick Actions</div><div class="db-card-sub">Common operations</div></div>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('emergencies.index') }}?status=active"
               class="db-quick-btn" style="background:#f93b1d;color:white;box-shadow:0 4px 14px rgba(249,59,29,0.35);">
                <i class="bi bi-lightning-charge-fill"></i> Active Incidents
            </a>
            <a href="{{ route('emergencies.index') }}"
               class="db-quick-btn" style="background:var(--bg-card);color:var(--text-primary);border:1.5px solid var(--border-color);">
                <i class="bi bi-clipboard2-pulse-fill" style="color:#1976d2;"></i> All Emergencies
            </a>
            <a href="{{ route('reports') }}"
               class="db-quick-btn" style="background:var(--bg-card);color:var(--text-primary);border:1.5px solid var(--border-color);">
                <i class="bi bi-bar-chart-line-fill" style="color:#27ae60;"></i> View Reports
            </a>
        </div>
    </div>
</div>

{{-- ══ STYLES ═════════════════════════════════════════════════════════════ --}}
<style>
@keyframes fadeUp    { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
@keyframes slideDown { from{opacity:0;transform:translateY(-10px)} to{opacity:1;transform:translateY(0)} }
.anim-fade       { opacity:0;animation:fadeUp .5s ease forwards; }
.anim-slide-down { animation:slideDown .4s ease forwards; }

.db-banner { border-radius:13px;padding:16px 22px;margin-bottom:18px;display:flex;align-items:center;justify-content:space-between;gap:16px;position:relative;overflow:hidden; }
.db-banner--critical { background:linear-gradient(135deg,#b71c1c 0%,#c62828 40%,#e53935 100%);box-shadow:0 6px 28px rgba(183,28,28,0.4); }
.db-banner--safe     { background:linear-gradient(135deg,#1b5e20,#2e7d32);box-shadow:0 4px 20px rgba(27,94,32,0.3); }
.db-banner-pulse { width:40px;height:40px;background:rgba(255,255,255,0.15);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;animation:pulse-scale 1.8s ease-in-out infinite; }
.db-banner-btn   { background:white;color:#c62828;padding:9px 22px;border-radius:9px;font-weight:700;font-size:13px;text-decoration:none;white-space:nowrap;flex-shrink:0;transition:transform .15s,box-shadow .15s; }
.db-banner-btn:hover { transform:scale(1.04);box-shadow:0 4px 14px rgba(0,0,0,0.2); }

.db-today-strip { background:var(--bg-card);border-radius:12px;padding:13px 22px;margin-bottom:18px;display:flex;align-items:center;flex-wrap:wrap;gap:8px;box-shadow:var(--shadow-card);border:1px solid var(--border-color); }
.db-today-item  { display:flex;align-items:center;gap:7px;font-size:13px;color:var(--text-secondary);padding:0 12px; }
.db-today-item:first-child { padding-left:0; }
.db-today-item strong { color:var(--text-primary); }
.db-today-divider { width:1px;height:20px;background:var(--border-color); }

.db-kpi-card { background:var(--bg-card);border-radius:14px;padding:20px 20px 22px;box-shadow:var(--shadow-card);position:relative;overflow:hidden;transition:transform .2s,box-shadow .2s;cursor:default;border:1px solid var(--border-color); }
.db-kpi-card:hover { transform:translateY(-4px);box-shadow:0 12px 32px rgba(0,0,0,0.14); }
.db-kpi-value { font-size:44px;font-weight:900;line-height:1;margin-bottom:4px; }
.db-kpi-label { font-size:13px;font-weight:700;color:var(--text-primary); }
.db-kpi-sub   { font-size:11px;color:var(--text-muted);margin-top:3px; }

.db-card { background:var(--bg-card);border-radius:14px;box-shadow:var(--shadow-card);transition:background .3s;border:1px solid var(--border-color); }
.db-card-header { display:flex;align-items:center;gap:10px; }
.db-card-icon   { width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:15px;flex-shrink:0; }
.db-card-title  { font-size:14px;font-weight:700;color:var(--text-primary); }
.db-card-sub    { font-size:11px;color:var(--text-muted); }
.db-card-link   { margin-left:auto;font-size:12px;color:#f93b1d;text-decoration:none;font-weight:600;white-space:nowrap; }
.db-card-link:hover { text-decoration:underline; }

.db-feed-item { display:flex;align-items:center;gap:11px;padding:11px 16px;border-bottom:1px solid var(--border-color);text-decoration:none;transition:background .15s; }
.db-feed-item:last-child { border-bottom:none; }
.db-feed-item:hover { background:var(--bg-hover); }

.db-quick-btn { display:inline-flex;align-items:center;gap:7px;padding:10px 18px;border-radius:10px;font-size:13px;font-weight:700;text-decoration:none;transition:transform .15s,opacity .15s;white-space:nowrap; }
.db-quick-btn:hover { transform:translateY(-2px);opacity:.92; }

@keyframes pulse-green { 0%,100%{box-shadow:0 0 0 3px rgba(34,197,94,0.25)} 50%{box-shadow:0 0 0 7px rgba(34,197,94,0.06)} }
@keyframes pulse-scale { 0%,100%{transform:scale(1)} 50%{transform:scale(1.14)} }
@keyframes shimmer     { 0%{left:-100%} 100%{left:200%} }
@keyframes pulse-dot   { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:.4;transform:scale(1.5)} }

</style>

{{-- Google Maps API --}}
<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCJqRDB6viJn-uCAtIvN1_j4HRsvVs5y5w"></script>

{{-- Pre-computed map data injected here (safe from Blade @push filesystem closure issue) --}}
<script>
    window._mapIncidents = {!! json_encode($mapIncidents) !!};
</script>

@endsection

@push('scripts')


<script>
// ── Live Clock ───────────────────────────────────────────────────────────────
(function () {
    const pad = n => String(n).padStart(2, '0');
    const D = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    const M = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    function tick() {
        const now = new Date(), h = now.getHours(), ampm = h >= 12 ? 'PM' : 'AM';
        const d = document.getElementById('header-date');
        const c = document.getElementById('header-clock');
        if (d) d.textContent = `${D[now.getDay()]}, ${M[now.getMonth()]} ${now.getDate()}, ${now.getFullYear()}`;
        if (c) c.textContent = `${pad(h % 12 || 12)}:${pad(now.getMinutes())}:${pad(now.getSeconds())} ${ampm}`;
    }
    tick(); setInterval(tick, 1000);
})();

// ── Count-up ─────────────────────────────────────────────────────────────────
function runCountUp() {
    document.querySelectorAll('.count-up').forEach(el => {
        const target = parseInt(el.dataset.target, 10);
        if (!target) { el.textContent = '0'; return; }
        const dur = 900, start = performance.now();
        function step(ts) {
            const p = Math.min((ts - start) / dur, 1), ease = 1 - Math.pow(1 - p, 3);
            el.textContent = Math.floor(ease * target);
            if (p < 1) requestAnimationFrame(step); else el.textContent = target;
        }
        requestAnimationFrame(step);
    });
}
document.addEventListener('DOMContentLoaded', () => setTimeout(runCountUp, 200));

// ── Live Incident Map (Google Maps) ──────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
    const mapEl = document.getElementById('dashboard-map');
    if (!mapEl || typeof google === 'undefined') return;

    // Default center: Panabo City, Davao del Norte
    const defaultCenter = { lat: 7.3103, lng: 125.6839 };

    const map = window._gmap = new google.maps.Map(mapEl, {
        center: defaultCenter,
        zoom: 12,
        mapTypeId: 'roadmap',
        styles: [
            { featureType:'poi', elementType:'labels', stylers:[{ visibility:'off' }] },
            { featureType:'transit', elementType:'labels', stylers:[{ visibility:'off' }] },
        ],
        mapTypeControl: false,
        fullscreenControl: true,
        streetViewControl: false,
    });

    const typeColors = {
        fire:       '#e53935',
        flood:      '#1976d2',
        crime:      '#6d4c41',
        medical:    '#e91e63',
        accident:   '#f57c00',
        sos:        '#c62828',
        shake:      '#c62828',
        bubble_sos: '#c62828',
        other:      '#9098b1',
    };

    const typeEmojis = {
        fire:'🔥', flood:'🌊', crime:'🚔', medical:'🚑',
        accident:'🚗', sos:'🆘', shake:'🆘', bubble_sos:'🆘', other:'⚡',
    };

    // Inject incidents from PHP (safe inline data)
    const incidents = window._mapIncidents || [];

    const bounds   = new google.maps.LatLngBounds();
    const infoWin  = new google.maps.InfoWindow();
    let   hasPoint = false;

    incidents.forEach(function (inc) {
        const lat = parseFloat(inc.latitude);
        const lng = parseFloat(inc.longitude);
        if (!lat || !lng || isNaN(lat) || isNaN(lng)) return;

        const color       = typeColors[inc.type]  || '#9098b1';
        const emoji       = typeEmojis[inc.type]  || '⚡';
        const statusColor = { active:'#f57c00', pending:'#f9a825', resolved:'#27ae60' }[inc.status] || '#9098b1';
        const detailUrl   = `/emergencies/${inc.label}/${inc.id}`;
        const isPulse     = inc.status === 'active' || inc.status === 'pending';
        const pos         = { lat, lng };

        // Custom HTML marker using AdvancedMarkerElement fallback via legacy Marker + label trick
        const marker = new google.maps.Marker({
            position: pos,
            map,
            title: inc.title,
            icon: {
                path: google.maps.SymbolPath.CIRCLE,
                scale: 18,
                fillColor: color,
                fillOpacity: 1,
                strokeColor: '#ffffff',
                strokeWeight: 3,
            },
            label: {
                text: emoji,
                fontSize: '14px',
            },
            animation: isPulse ? google.maps.Animation.BOUNCE : null,
        });

        // Stop bounce after 2 cycles (1400ms each = ~3s)
        if (isPulse) setTimeout(() => marker.setAnimation(null), 3000);

        marker.addListener('click', function () {
            infoWin.setContent(`
                <div style="min-width:200px;font-family:sans-serif;">
                    <div style="font-weight:700;font-size:13px;margin-bottom:4px;">${emoji} ${inc.title}</div>
                    <div style="font-size:11px;color:#566274;margin-bottom:6px;">📍 ${inc.location}</div>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:8px;">
                        <span style="padding:2px 8px;border-radius:10px;font-size:10px;font-weight:700;background:${statusColor}22;color:${statusColor};">${inc.status.toUpperCase()}</span>
                        <span style="padding:2px 8px;border-radius:10px;font-size:10px;font-weight:700;background:${color}22;color:${color};">${inc.severity.toUpperCase()}</span>
                    </div>
                    <div style="font-size:10px;color:#9098b1;margin-bottom:8px;">🕐 ${inc.reported}</div>
                    <a href="${detailUrl}" style="display:block;text-align:center;background:#f93b1d;color:white;padding:6px 0;border-radius:7px;font-size:12px;font-weight:700;text-decoration:none;">View Details →</a>
                </div>
            `);
            infoWin.open(map, marker);
        });

        bounds.extend(pos);
        hasPoint = true;
    });

    // Fit map to all markers, or keep default center
    if (hasPoint) {
        map.fitBounds(bounds);
        // Don't zoom in too far on single marker
        google.maps.event.addListenerOnce(map, 'bounds_changed', function () {
            if (map.getZoom() > 15) map.setZoom(15);
        });
    }
});

// ── Charts ────────────────────────────────────────────────────────────────────
let typeChartInst = null, sevChartInst = null;

function chartColors() {
    const dark = document.documentElement.getAttribute('data-theme') === 'dark';
    return { grid: dark?'#262d3f':'#f0f2f7', tick: dark?'#6b7280':'#9098b1', legend: dark?'#9098b1':'#566274', border: dark?'#1a1f2e':'#ffffff' };
}

function buildTypeChart(data) {
    const tc = chartColors();
    const labels = { fire:'🔥 Fire', flood:'🌊 Flood', crime:'🚔 Crime', medical:'🚑 Medical', gas_leak:'⚠️ Gas Leak', hostage:'🚨 Hostage', accident:'🚗 Accident', sos:'🆘 SOS', other:'⚡ Other' };
    const colors = ['#e53935','#f57c00','#fbc02d','#388e3c','#1565c0','#8e44ad','#16a085','#c0392b','#9098b1'];
    if (typeChartInst) typeChartInst.destroy();
    typeChartInst = new Chart(document.getElementById('typeChart'), {
        type: 'doughnut',
        data: {
            labels: Object.keys(data).map(k => labels[k] || k),
            datasets:[{ data: Object.values(data), backgroundColor: colors, borderWidth: 4, borderColor: tc.border, hoverOffset: 10 }]
        },
        options: { responsive:true, cutout:'60%', plugins:{ legend:{ position:'bottom', labels:{ color:tc.legend, font:{size:11}, padding:12, usePointStyle:true }}, tooltip:{ backgroundColor:'#1a2035', padding:10, cornerRadius:8 }}}
    });
}

function buildSevChart(data) {
    const tc = chartColors(), order = ['critical','high','medium','low'];
    const colors = { critical:'#c62828', high:'#f57c00', medium:'#fbc02d', low:'#388e3c' };
    if (sevChartInst) sevChartInst.destroy();
    sevChartInst = new Chart(document.getElementById('severityChart'), {
        type: 'bar',
        data: {
            labels: order.map(k => k.charAt(0).toUpperCase()+k.slice(1)),
            datasets:[{ data: order.map(k => data[k]||0), backgroundColor: order.map(k => colors[k]), borderRadius: 8, borderSkipped: false, barThickness: 44 }]
        },
        options: { responsive:true, plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1a2035',padding:10,cornerRadius:8}}, scales:{ y:{beginAtZero:true, ticks:{stepSize:1,font:{size:11},color:tc.tick}, grid:{color:tc.grid}}, x:{grid:{display:false}, ticks:{font:{size:12,weight:'600'},color:tc.tick}}}}
    });
}

function rerenderChartsForTheme() {
    if (_typeData) buildTypeChart(_typeData);
    if (_sevData)  buildSevChart(_sevData);
}

let _typeData, _sevData;
document.addEventListener('DOMContentLoaded', () => {
    _typeData = @json($byType);
    _sevData  = @json($bySeverity);
    buildTypeChart(_typeData);
    buildSevChart(_sevData);
});
// ══════════════════════════════════════════════════════════════════════════════
// REAL-TIME ALERT SYSTEM
// Polls Firebase RTDB every 10s for new emergency reports across all labels.
// On new report → updates KPI counters, feeds the recent list, map, and
// fires a toast + browser notification without any page refresh.
// ══════════════════════════════════════════════════════════════════════════════
(function () {
    const FIREBASE_URL = 'https://lifeguard-cefd9-default-rtdb.asia-southeast1.firebasedatabase.app/';
    const LABELS = [
        'crime-report','medical-report','fire-report','flood-report',
        'accident-report','other-report','emergency-high-red'
    ];
    const POLL_INTERVAL = 10000; // 10 seconds

    // Track seen report IDs so we only alert on genuinely new ones
    const seenIds = new Set(
        (window._mapIncidents || []).map(i => i.id).filter(Boolean)
    );

    // ── Request browser notification permission ──────────────────────────────
    if ('Notification' in window && Notification.permission === 'default') {
        Notification.requestPermission();
    }

    // ── Toast helper ─────────────────────────────────────────────────────────
    function showToast(report) {
        const container = document.getElementById('rt-toast-container');
        if (!container) return;

        const typeColors = {
            fire:'#e53935', flood:'#1976d2', crime:'#6d4c41',
            medical:'#e91e63', accident:'#f57c00',
            sos:'#c62828', shake:'#c62828', bubble_sos:'#c62828', other:'#9098b1'
        };
        const typeEmojis = {
            fire:'🔥', flood:'🌊', crime:'🚔', medical:'🚑',
            accident:'🚗', sos:'🆘', shake:'🆘', bubble_sos:'🆘', other:'⚡'
        };
        const color = typeColors[report.type] || '#9098b1';
        const emoji = typeEmojis[report.type] || '⚡';
        const isCritical = report.priority === 'critical' || report.type === 'shake' || report.type === 'bubble_sos';

        const toast = document.createElement('div');
        toast.style.cssText = `
            background:white; border-radius:12px; padding:14px 18px;
            box-shadow:0 8px 32px rgba(0,0,0,0.18); min-width:300px; max-width:380px;
            border-left:4px solid ${color}; pointer-events:all;
            animation:toastIn .35s ease forwards; position:relative; overflow:hidden;
            ${isCritical ? 'border:2px solid ' + color + ';border-left:5px solid ' + color + ';' : ''}
        `;
        toast.innerHTML = `
            <div style="display:flex;align-items:flex-start;gap:10px;">
                <div style="width:38px;height:38px;background:${color}22;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0;">${emoji}</div>
                <div style="flex:1;min-width:0;">
                    <div style="font-size:12px;font-weight:800;color:#1a2035;margin-bottom:2px;">
                        ${isCritical ? '🚨 ' : ''}New ${report.type.toUpperCase()} Report
                    </div>
                    <div style="font-size:11px;color:#566274;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${report.title || report.barangay || 'Unknown location'}</div>
                    <div style="font-size:10px;color:#9098b1;margin-top:2px;">📍 ${report.barangay || 'Unknown'} • just now</div>
                </div>
                <button onclick="this.parentElement.parentElement.remove()"
                    style="background:none;border:none;cursor:pointer;color:#9098b1;font-size:16px;line-height:1;flex-shrink:0;padding:0;">×</button>
            </div>
            ${isCritical ? '<div style="margin-top:8px;padding-top:8px;border-top:1px solid #fce4ec;"><span style="font-size:10px;font-weight:700;color:'+color+';text-transform:uppercase;letter-spacing:.5px;">⚠ Critical Priority — Immediate Action Required</span></div>' : ''}
            <div style="position:absolute;bottom:0;left:0;height:3px;background:${color};animation:toastTimer 8s linear forwards;"></div>
        `;

        container.appendChild(toast);

        // Auto-remove after 8s
        setTimeout(() => {
            toast.style.animation = 'toastOut .3s ease forwards';
            setTimeout(() => toast.remove(), 300);
        }, 8000);
    }

    // ── Browser push notification ─────────────────────────────────────────────
    function pushNotification(report) {
        if ('Notification' in window && Notification.permission === 'granted') {
            const typeEmojis = {
                fire:'🔥', flood:'🌊', crime:'🚔', medical:'🚑',
                accident:'🚗', sos:'🆘', shake:'🆘', bubble_sos:'🆘', other:'⚡'
            };
            const emoji = typeEmojis[report.type] || '⚡';
            new Notification(`${emoji} New ${(report.type||'').toUpperCase()} Emergency`, {
                body: `📍 ${report.barangay || 'Unknown'} — ${report.status || 'Pending'}`,
                icon: '/favicon.ico',
                tag: report.reportId || Date.now(),
                requireInteraction: report.priority === 'critical',
            });
        }
    }

    // ── Update KPI counters in DOM ────────────────────────────────────────────
    function bumpCounter(selector, delta) {
        const el = document.querySelector(selector);
        if (!el) return;
        const cur = parseInt(el.textContent) || 0;
        el.textContent = cur + delta;
    }

    // ── Add entry to Recent Activity feed ────────────────────────────────────
    function prependFeedItem(report) {
        const feed = document.querySelector('.db-feed-item')?.parentElement;
        if (!feed) return;

        // Remove "No incidents yet" placeholder if present
        const empty = feed.querySelector('[style*="40px 20px"]');
        if (empty) empty.remove();

        const typeColors = {
            fire:'#e53935', flood:'#1976d2', crime:'#6d4c41', medical:'#e91e63',
            accident:'#f57c00', sos:'#c62828', shake:'#c62828', bubble_sos:'#c62828', other:'#9098b1'
        };
        const typeEmojis = {
            fire:'🔥', flood:'🌊', crime:'🚔', medical:'🚑',
            accident:'🚗', sos:'🆘', shake:'🆘', bubble_sos:'🆘', other:'⚡'
        };
        const stColors = { active:'#f57c00', pending:'#f9a825', resolved:'#27ae60' };
        const sc  = typeColors[report.type]   || '#9098b1';
        const ic  = typeEmojis[report.type]   || '⚡';
        const stc = stColors[report.status]   || '#9098b1';
        const title = report.title || `${(report.type||'other').charAt(0).toUpperCase() + (report.type||'other').slice(1)} Emergency — ${report.barangay||'Unknown'}`;
        const url   = `/emergencies/${report.label}/${report.reportId}`;

        const item = document.createElement('a');
        item.href = url;
        item.className = 'db-feed-item';
        item.style.cssText = 'animation:toastIn .4s ease forwards;';
        item.innerHTML = `
            <div style="width:36px;height:36px;border-radius:10px;background:${sc}22;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">${ic}</div>
            <div style="flex:1;min-width:0;">
                <div style="font-size:12px;font-weight:700;color:var(--text-primary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${title}</div>
                <div style="font-size:11px;color:var(--text-muted);margin-top:1px;">📍 ${report.barangay||'Unknown'}</div>
            </div>
            <div style="text-align:right;flex-shrink:0;">
                <span style="display:inline-flex;align-items:center;gap:4px;padding:3px 8px;border-radius:12px;font-size:10px;font-weight:700;background:${stc}22;color:${stc};">
                    <span style="width:6px;height:6px;border-radius:50%;background:${stc};display:inline-block;${report.status==='active'?'animation:pulse-dot 1.5s infinite;':''}"></span>
                    ${(report.status||'pending').charAt(0).toUpperCase()+(report.status||'pending').slice(1)}
                </span>
                <div style="font-size:10px;color:var(--text-muted);margin-top:3px;">just now</div>
            </div>
        `;
        feed.insertBefore(item, feed.firstChild);

        // Keep max 8 items
        const items = feed.querySelectorAll('.db-feed-item');
        if (items.length > 8) items[items.length - 1].remove();
    }

    // ── Add pin to Google Map ─────────────────────────────────────────────────
    function addMapPin(report) {
        if (!window._gmap) return;
        const lat = parseFloat(report.latitude);
        const lng = parseFloat(report.longitude);
        if (!lat || !lng || isNaN(lat) || isNaN(lng)) return;

        const typeColors = {
            fire:'#e53935', flood:'#1976d2', crime:'#6d4c41', medical:'#e91e63',
            accident:'#f57c00', sos:'#c62828', shake:'#c62828', bubble_sos:'#c62828', other:'#9098b1'
        };
        const typeEmojis = {
            fire:'🔥', flood:'🌊', crime:'🚔', medical:'🚑',
            accident:'🚗', sos:'🆘', shake:'🆘', bubble_sos:'🆘', other:'⚡'
        };
        const color = typeColors[report.type] || '#9098b1';
        const emoji = typeEmojis[report.type] || '⚡';

        const marker = new google.maps.Marker({
            position: { lat, lng },
            map: window._gmap,
            title: report.title || report.type,
            icon: {
                path: google.maps.SymbolPath.CIRCLE,
                scale: 18,
                fillColor: color,
                fillOpacity: 1,
                strokeColor: '#ffffff',
                strokeWeight: 3,
            },
            label: { text: emoji, fontSize: '14px' },
            animation: google.maps.Animation.BOUNCE,
        });
        setTimeout(() => marker.setAnimation(null), 3000);

        const infoWin = new google.maps.InfoWindow({
            content: `
                <div style="min-width:200px;font-family:sans-serif;">
                    <div style="font-weight:700;font-size:13px;margin-bottom:4px;">${emoji} ${report.title||report.type}</div>
                    <div style="font-size:11px;color:#566274;margin-bottom:6px;">📍 ${report.barangay||'Unknown'}</div>
                    <a href="/emergencies/${report.label}/${report.reportId}"
                       style="display:block;text-align:center;background:#f93b1d;color:white;padding:6px 0;border-radius:7px;font-size:12px;font-weight:700;text-decoration:none;">View Details →</a>
                </div>`
        });
        marker.addListener('click', () => infoWin.open(window._gmap, marker));
    }

    // ── Main poll function ────────────────────────────────────────────────────
    async function pollFirebase() {
        for (const label of LABELS) {
            try {
                const res = await fetch(
                    `${FIREBASE_URL}${label}.json?orderBy="$key"&limitToLast=5`,
                    { cache: 'no-store' }
                );
                if (!res.ok) continue;
                const data = await res.json();
                if (!data || typeof data !== 'object') continue;

                for (const [reportId, report] of Object.entries(data)) {
                    if (seenIds.has(reportId)) continue;
                    seenIds.add(reportId);

                    const enriched = {
                        ...report,
                        reportId,
                        label,
                        type:     (report.EmergencyType || 'other').toLowerCase(),
                        status:   (report.Status        || 'pending').toLowerCase(),
                        priority: (report.Priority      || 'high').toLowerCase(),
                        barangay: report.Barangay || report.Location?.Address || 'Unknown',
                        latitude:  report.Location?.Latitude  || null,
                        longitude: report.Location?.Longitude || null,
                        title: `${(report.EmergencyType||'Other').charAt(0).toUpperCase()+(report.EmergencyType||'other').slice(1)} Emergency — ${report.Barangay||'Unknown'}`,
                    };

                    // Update UI
                    showToast(enriched);
                    pushNotification(enriched);
                    prependFeedItem(enriched);
                    addMapPin(enriched);

                    // Bump KPI counters
                    bumpCounter('.count-up[data-target]', 0); // handled below
                    const totalEl = document.querySelectorAll('.db-kpi-value')[0];
                    const activeEl = document.querySelectorAll('.db-kpi-value')[1];
                    if (totalEl)  totalEl.textContent  = parseInt(totalEl.textContent  || 0) + 1;
                    if (activeEl && enriched.status !== 'resolved')
                        activeEl.textContent = parseInt(activeEl.textContent || 0) + 1;

                    // Flash critical KPI card red border
                    if (enriched.priority === 'critical') {
                        const critEl = document.querySelectorAll('.db-kpi-value')[3];
                        if (critEl) critEl.textContent = parseInt(critEl.textContent || 0) + 1;
                        const critCard = critEl?.closest('.db-kpi-card');
                        if (critCard) {
                            critCard.style.boxShadow = '0 0 0 3px #f93b1d55';
                            setTimeout(() => critCard.style.boxShadow = '', 3000);
                        }
                    }

                    // Update critical banner if needed
                    const banner = document.querySelector('.db-banner--safe');
                    if (banner && enriched.priority === 'critical') {
                        banner.className = banner.className.replace('db-banner--safe','db-banner--critical');
                        banner.innerHTML = `
                            <div style="display:flex;align-items:center;gap:14px;">
                                <div class="db-banner-pulse"><i class="bi bi-exclamation-triangle-fill" style="color:white;font-size:17px;"></i></div>
                                <div>
                                    <div style="color:white;font-weight:800;font-size:13px;text-transform:uppercase;letter-spacing:.8px;">⚠ Critical Emergency Active</div>
                                    <div style="color:rgba(255,255,255,.85);font-size:12px;">${enriched.title}</div>
                                </div>
                            </div>
                            <a href="/emergencies" class="db-banner-btn">View Now →</a>`;
                    }

                    console.log(`[RT] New report: ${reportId} (${label})`);
                }
            } catch (e) {
                console.warn(`[RT] Poll error for ${label}:`, e.message);
            }
        }
    }

    // ── Kick off polling ──────────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function () {
        // Initial poll after 3s (let page settle)
        setTimeout(pollFirebase, 3000);
        // Then every 10s
        setInterval(pollFirebase, POLL_INTERVAL);
        console.log('[RT] Real-time polling started — interval:', POLL_INTERVAL + 'ms');
    });

    // ── Inject toast animation styles ─────────────────────────────────────────
    const rtStyle = document.createElement('style');
    rtStyle.textContent = `
        @keyframes toastIn  { from{opacity:0;transform:translateX(40px)} to{opacity:1;transform:translateX(0)} }
        @keyframes toastOut { from{opacity:1;transform:translateX(0)} to{opacity:0;transform:translateX(40px)} }
        @keyframes toastTimer { from{width:100%} to{width:0} }
    `;
    document.head.appendChild(rtStyle);

})();

// ── Map type switcher ─────────────────────────────────────────────────────────
function setMapType(type) {
    if (window._gmap) window._gmap.setMapTypeId(type);
    const btns = { roadmap:'btn-roadmap', satellite:'btn-satellite', hybrid:'btn-hybrid' };
    Object.entries(btns).forEach(([t, id]) => {
        const btn = document.getElementById(id);
        if (!btn) return;
        if (t === type) {
            btn.style.background = '#f93b1d';
            btn.style.color      = 'white';
        } else {
            btn.style.background = 'var(--bg-card)';
            btn.style.color      = 'var(--text-secondary)';
        }
    });
}
</script>

<style>
@keyframes map-pulse {
    0%,100% { box-shadow: 0 0 0 0 rgba(249,59,29,0.5); }
    50%      { box-shadow: 0 0 0 10px rgba(249,59,29,0); }
}
</style>
@endpush
