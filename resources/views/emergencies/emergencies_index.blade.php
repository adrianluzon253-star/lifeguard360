@extends('layouts.app')

@section('title', 'Emergencies')
@section('page-title', 'Emergencies')
@section('page-subtitle', 'Manage and monitor all emergency incidents')

@section('content')

{{-- ══════════════════════════════════════════════════════════════════════
     STAT CARDS
══════════════════════════════════════════════════════════════════════ --}}
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-sm-6">
        <div class="em-stat-card" onclick="filterQuick('')" style="cursor:pointer;">
            <div>
                <div class="em-stat-label">Total Incidents</div>
                <div class="em-stat-value" style="color:#1a2035;">{{ $stats['total'] }}</div>
                <div class="em-stat-sub">All time records</div>
            </div>
            <div class="em-stat-icon" style="background:#e3f2fd;">
                <i class="bi bi-clipboard2-pulse-fill" style="color:#1976d2;font-size:22px;"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="em-stat-card" onclick="filterQuick('active')" style="cursor:pointer;">
            <div>
                <div class="em-stat-label">Active</div>
                <div class="em-stat-value" style="color:#f57c00;">{{ $stats['active'] }}</div>
                <div class="em-stat-sub">In progress</div>
            </div>
            <div class="em-stat-icon" style="background:#fff3e0;">
                <i class="bi bi-lightning-charge-fill" style="color:#f57c00;font-size:22px;"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="em-stat-card" onclick="filterQuick('resolved')" style="cursor:pointer;">
            <div>
                <div class="em-stat-label">Resolved</div>
                <div class="em-stat-value" style="color:#27ae60;">{{ $stats['resolved'] }}</div>
                <div class="em-stat-sub">Successfully closed</div>
            </div>
            <div class="em-stat-icon" style="background:#e8f5e9;">
                <i class="bi bi-check-circle-fill" style="color:#27ae60;font-size:22px;"></i>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div class="em-stat-card" onclick="filterQuick('critical')" style="cursor:pointer;">
            <div>
                <div class="em-stat-label">Critical Alerts</div>
                <div class="em-stat-value" style="color:#c62828;">{{ $stats['critical'] }}</div>
                <div class="em-stat-sub">Needs immediate action</div>
            </div>
            <div class="em-stat-icon" style="background:#fce4ec;">
                <i class="bi bi-exclamation-triangle-fill" style="color:#c62828;font-size:22px;"></i>
            </div>
        </div>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════════════════
     SEARCH + FILTERS + ADD BUTTON
══════════════════════════════════════════════════════════════════════ --}}
<div style="background:white;border-radius:14px;padding:20px 22px;margin-bottom:20px;box-shadow:0 2px 12px rgba(0,0,0,0.07);">
    <form method="GET" action="{{ route('emergencies.index') }}" id="filter-form">
        <div class="row g-2 align-items-center">

            {{-- Search --}}
            <div class="col-lg-4 col-md-12">
                <div style="position:relative;">
                    <i class="bi bi-search" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:#9098b1;font-size:14px;pointer-events:none;"></i>
                    <input type="text" name="search" id="search-input"
                           value="{{ request('search') }}"
                           placeholder="Search by title, location or type..."
                           style="width:100%;padding:10px 12px 10px 36px;border:1.5px solid #e8eaf0;border-radius:9px;font-size:13px;color:#1a2035;outline:none;transition:border-color .2s;"
                           onfocus="this.style.borderColor='#f93b1d'"
                           onblur="this.style.borderColor='#e8eaf0'">
                </div>
            </div>

            {{-- Status Filter --}}
            <div class="col-lg-2 col-md-4 col-sm-6">
                <select name="status" id="status-filter" onchange="this.form.submit()"
                        style="width:100%;padding:10px 12px;border:1.5px solid #e8eaf0;border-radius:9px;font-size:13px;color:#566274;outline:none;background:white;cursor:pointer;">
                    <option value="">All Statuses</option>
                    <option value="active"   {{ request('status')=='active'   ? 'selected':'' }}>🟠 Active</option>
                    <option value="pending"  {{ request('status')=='pending'  ? 'selected':'' }}>🟡 Pending</option>
                    <option value="resolved" {{ request('status')=='resolved' ? 'selected':'' }}>🟢 Resolved</option>
                    <option value="critical" {{ request('status')=='critical' ? 'selected':'' }}>🔴 Critical</option>
                </select>
            </div>

            {{-- Severity Filter --}}
            <div class="col-lg-2 col-md-4 col-sm-6">
                <select name="severity" onchange="this.form.submit()"
                        style="width:100%;padding:10px 12px;border:1.5px solid #e8eaf0;border-radius:9px;font-size:13px;color:#566274;outline:none;background:white;cursor:pointer;">
                    <option value="">All Severity</option>
                    <option value="critical" {{ request('severity')=='critical' ? 'selected':'' }}>🔴 Critical</option>
                    <option value="high"     {{ request('severity')=='high'     ? 'selected':'' }}>🟠 High</option>
                    <option value="medium"   {{ request('severity')=='medium'   ? 'selected':'' }}>🟡 Medium</option>
                    <option value="low"      {{ request('severity')=='low'      ? 'selected':'' }}>🟢 Low</option>
                </select>
            </div>

            {{-- Type Filter --}}
            <div class="col-lg-2 col-md-4 col-sm-6">
                <select name="type" onchange="this.form.submit()"
                        style="width:100%;padding:10px 12px;border:1.5px solid #e8eaf0;border-radius:9px;font-size:13px;color:#566274;outline:none;background:white;cursor:pointer;">
                    <option value="">All Types</option>
                    @foreach(['fire'=>'🔥 Fire','flood'=>'🌊 Flood','crime'=>'🚔 Crime','medical'=>'🚑 Medical','gas_leak'=>'⚠️ Gas Leak','hostage'=>'🚨 Hostage','accident'=>'🚗 Accident','earthquake'=>'🌍 Earthquake'] as $val=>$lbl)
                        <option value="{{ $val }}" {{ request('type')==$val ? 'selected':'' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Actions --}}
            <div class="col-lg-2 col-md-12 d-flex gap-2 justify-content-end">
                <button type="submit"
                        style="background:#1a2035;color:white;border:none;padding:10px 16px;border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;white-space:nowrap;">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if(request()->hasAny(['search','status','severity','type']))
                    <a href="{{ route('emergencies.index') }}"
                       style="background:#f0f2f7;color:#566274;border:none;padding:10px 14px;border-radius:9px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;">
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </div>
        </div>
    </form>
</div>

{{-- ══════════════════════════════════════════════════════════════════════
     TABLE
══════════════════════════════════════════════════════════════════════ --}}
<div style="background:white;border-radius:14px;box-shadow:0 2px 12px rgba(0,0,0,0.07);overflow:hidden;">

    {{-- Table Header --}}
    <div style="padding:18px 24px;border-bottom:1px solid #f0f2f7;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
        <div>
            <h6 style="margin:0;font-size:15px;font-weight:700;color:#1a2035;">All Emergencies</h6>
            <div style="font-size:12px;color:#9098b1;margin-top:2px;">
                Showing {{ $emergencies->firstItem() ?? 0 }}–{{ $emergencies->lastItem() ?? 0 }} of {{ $emergencies->total() }} incidents
            </div>
        </div>
        <a href="{{ route('emergencies.create') }}"
           style="background:#f93b1d;color:white;padding:10px 20px;border-radius:9px;text-decoration:none;font-size:13px;font-weight:700;display:inline-flex;align-items:center;gap:7px;box-shadow:0 4px 12px rgba(249,59,29,0.35);transition:transform .15s,box-shadow .15s;"
           onmouseover="this.style.transform='translateY(-2px)';this.style.boxShadow='0 6px 18px rgba(249,59,29,0.45)'"
           onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 4px 12px rgba(249,59,29,0.35)'">
            <i class="bi bi-plus-lg" style="font-size:15px;"></i> Add New Emergency
        </a>
    </div>

    @if($emergencies->isEmpty())
        <div style="text-align:center;padding:70px 20px;color:#9098b1;">
            <div style="font-size:52px;margin-bottom:14px;">📭</div>
            <p style="font-size:15px;font-weight:600;margin:0 0 6px;">No emergencies found</p>
            <p style="font-size:13px;margin:0;">Try adjusting your filters or search term.</p>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;min-width:900px;">
                <thead>
                    <tr style="background:#f8f9fb;">
                        <th class="em-th">ID</th>
                        <th class="em-th">Type</th>
                        <th class="em-th">Title & Location</th>
                        <th class="em-th">Date & Time</th>
                        <th class="em-th">Severity</th>
                        <th class="em-th">Status</th>
                        <th class="em-th">Responders</th>
                        <th class="em-th" style="text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($emergencies as $emergency)
                    <tr class="em-row" onclick="window.location='{{ route('emergencies.show', $emergency) }}'" style="cursor:pointer;">

                        {{-- ID --}}
                        <td style="padding:14px 16px;">
                            <code style="background:#f0f2f7;padding:3px 8px;border-radius:6px;font-size:11px;color:#566274;font-weight:700;">#{{ str_pad($emergency->id, 4, '0', STR_PAD_LEFT) }}</code>
                        </td>

                        {{-- Type --}}
                        <td style="padding:14px 16px;">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <span style="font-size:22px;">{{ $emergency->type_icon ?? '⚡' }}</span>
                                <span style="font-size:12px;color:#566274;font-weight:600;text-transform:capitalize;">{{ str_replace('_',' ',$emergency->type) }}</span>
                            </div>
                        </td>

                        {{-- Title & Location --}}
                        <td style="padding:14px 16px;max-width:220px;">
                            <div style="font-size:13px;font-weight:700;color:#1a2035;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $emergency->title }}</div>
                            <div style="font-size:11px;color:#9098b1;margin-top:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                                <i class="bi bi-geo-alt-fill" style="color:#f93b1d;font-size:10px;"></i> {{ $emergency->location }}
                            </div>
                        </td>

                        {{-- Date & Time --}}
                        <td style="padding:14px 16px;">
                            <div style="font-size:12px;font-weight:600;color:#1a2035;">{{ $emergency->reported_at->format('M d, Y') }}</div>
                            <div style="font-size:11px;color:#9098b1;">{{ $emergency->reported_at->format('h:i A') }}</div>
                            <div style="font-size:10px;color:#b0bec5;margin-top:2px;">{{ $emergency->reported_at->diffForHumans() }}</div>
                        </td>

                        {{-- Severity --}}
                        <td style="padding:14px 16px;">
                            @php
                                $sevConfig = [
                                    'critical' => ['bg'=>'#fde8e8','color'=>'#c62828','dot'=>'#c62828'],
                                    'high'     => ['bg'=>'#fff3e0','color'=>'#f57c00','dot'=>'#f57c00'],
                                    'medium'   => ['bg'=>'#fffde7','color'=>'#f9a825','dot'=>'#fbc02d'],
                                    'low'      => ['bg'=>'#e8f5e9','color'=>'#2e7d32','dot'=>'#388e3c'],
                                ];
                                $sc = $sevConfig[$emergency->severity] ?? ['bg'=>'#f0f2f7','color'=>'#566274','dot'=>'#9098b1'];
                            @endphp
                            <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;background:{{ $sc['bg'] }};color:{{ $sc['color'] }};">
                                <span style="width:7px;height:7px;border-radius:50%;background:{{ $sc['dot'] }};"></span>
                                {{ strtoupper($emergency->severity) }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td style="padding:14px 16px;">
                            @php
                                $stConfig = [
                                    'active'   => ['bg'=>'#fff3e0','color'=>'#e65100','dot'=>'#f57c00'],
                                    'pending'  => ['bg'=>'#fffde7','color'=>'#f57f17','dot'=>'#fbc02d'],
                                    'resolved' => ['bg'=>'#e8f5e9','color'=>'#1b5e20','dot'=>'#388e3c'],
                                ];
                                $stc = $stConfig[$emergency->status] ?? ['bg'=>'#f0f2f7','color'=>'#566274','dot'=>'#9098b1'];
                            @endphp
                            <span style="display:inline-flex;align-items:center;gap:5px;padding:4px 11px;border-radius:20px;font-size:11px;font-weight:700;background:{{ $stc['bg'] }};color:{{ $stc['color'] }};">
                                <span style="width:7px;height:7px;border-radius:50%;background:{{ $stc['dot'] }};{{ $emergency->status === 'active' ? 'animation:pulse-dot 1.5s infinite;' : '' }}"></span>
                                {{ ucfirst($emergency->status) }}
                            </span>
                        </td>

                        {{-- Responders --}}
                        <td style="padding:14px 16px;">
                            @if($emergency->responders->isNotEmpty())
                                <div style="display:flex;align-items:center;gap:4px;flex-wrap:wrap;">
                                    @foreach($emergency->responders->take(3) as $r)
                                    <div title="{{ $r->name }}" style="width:28px;height:28px;background:linear-gradient(135deg,#f93b1d,#ea1e63);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:11px;border:2px solid white;margin-left:-4px;first:margin-left:0;">
                                        {{ strtoupper(substr($r->name,0,1)) }}
                                    </div>
                                    @endforeach
                                    @if($emergency->responders->count() > 3)
                                    <div style="width:28px;height:28px;background:#f0f2f7;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#566274;font-size:10px;font-weight:700;border:2px solid white;margin-left:-4px;">
                                        +{{ $emergency->responders->count() - 3 }}
                                    </div>
                                    @endif
                                </div>
                            @else
                                <span style="font-size:11px;color:#b0bec5;font-style:italic;">Unassigned</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td style="padding:14px 16px;text-align:center;" onclick="event.stopPropagation()">
                            <div style="display:flex;align-items:center;justify-content:center;gap:6px;">
                                <a href="{{ route('emergencies.show', $emergency) }}"
                                   title="View Details"
                                   style="width:32px;height:32px;background:#e8eaf6;color:#3949ab;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;transition:background .15s;"
                                   onmouseover="this.style.background='#3949ab';this.style.color='white'"
                                   onmouseout="this.style.background='#e8eaf6';this.style.color='#3949ab'">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('emergencies.edit', $emergency) }}"
                                   title="Edit"
                                   style="width:32px;height:32px;background:#e8f5e9;color:#2e7d32;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;transition:background .15s;"
                                   onmouseover="this.style.background='#2e7d32';this.style.color='white'"
                                   onmouseout="this.style.background='#e8f5e9';this.style.color='#2e7d32'">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @if($emergency->status !== 'resolved')
                                <form action="{{ route('emergencies.resolve', $emergency) }}" method="POST" onsubmit="return confirm('Mark this emergency as resolved?')">
                                    @csrf @method('PATCH')
                                    <button type="submit"
                                            title="Mark Resolved"
                                            style="width:32px;height:32px;background:#e8f5e9;color:#27ae60;border:none;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px;cursor:pointer;transition:background .15s;"
                                            onmouseover="this.style.background='#27ae60';this.style.color='white'"
                                            onmouseout="this.style.background='#e8f5e9';this.style.color='#27ae60'">
                                        <i class="bi bi-check-lg"></i>
                                    </button>
                                </form>
                                @endif
                                <form action="{{ route('emergencies.destroy', $emergency) }}" method="POST" onsubmit="return confirm('Delete this emergency? This cannot be undone.')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                            title="Delete"
                                            style="width:32px;height:32px;background:#fce4ec;color:#c62828;border:none;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;font-size:14px;cursor:pointer;transition:background .15s;"
                                            onmouseover="this.style.background='#c62828';this.style.color='white'"
                                            onmouseout="this.style.background='#fce4ec';this.style.color='#c62828'">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($emergencies->hasPages())
        <div style="padding:16px 24px;border-top:1px solid #f0f2f7;display:flex;justify-content:flex-end;">
            {{ $emergencies->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
        @endif
    @endif
</div>

{{-- Scoped styles --}}
<style>
.em-stat-card {
    background: white;
    border-radius: 14px;
    padding: 20px 18px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    transition: transform .2s, box-shadow .2s;
}
.em-stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.11);
}
.em-stat-label {
    font-size: 11px;
    color: #9098b1;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 8px;
}
.em-stat-value {
    font-size: 36px;
    font-weight: 800;
    line-height: 1;
}
.em-stat-sub {
    font-size: 11px;
    color: #9098b1;
    margin-top: 5px;
}
.em-stat-icon {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.em-th {
    padding: 13px 16px;
    font-size: 11px;
    font-weight: 700;
    color: #9098b1;
    text-transform: uppercase;
    letter-spacing: 0.4px;
    text-align: left;
    white-space: nowrap;
}
.em-row {
    border-top: 1px solid #f0f2f7;
    transition: background .15s;
}
.em-row:hover { background: #fafbff; }
@keyframes pulse-dot {
    0%,100% { opacity:1; transform:scale(1); }
    50%      { opacity:.5; transform:scale(1.4); }
}
</style>

@endsection

@push('scripts')
<script>
// Quick filter from stat cards
function filterQuick(status) {
    const url = new URL(window.location.href);
    if (status) url.searchParams.set('status', status);
    else url.searchParams.delete('status');
    window.location.href = url.toString();
}

// Live search debounce
let searchTimer;
document.getElementById('search-input').addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        document.getElementById('filter-form').submit();
    }, 600);
});
</script>
@endpush
