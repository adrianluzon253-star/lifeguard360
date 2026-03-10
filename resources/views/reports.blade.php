@extends('layouts.app')

@section('title', 'Reports — LifeGuard360')
@section('page-title', 'Reports')
@section('page-subtitle', 'Emergency analytics and incident summary')

@section('content')

{{-- ══ FILTER BAR ════════════════════════════════════════════════════════ --}}
<div style="background:var(--bg-card);border-radius:14px;padding:18px 24px;margin-bottom:20px;box-shadow:var(--shadow-card);border:1px solid var(--border-color);">
    <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
        <div style="display:flex;align-items:center;gap:8px;">
            <i class="bi bi-calendar-range" style="color:#f93b1d;font-size:16px;"></i>
            <span style="font-size:13px;font-weight:700;color:var(--text-primary);">Date Range</span>
        </div>

        <input type="date" id="rpt-from"
               style="padding:8px 12px;border:1.5px solid var(--border-color);border-radius:8px;font-size:13px;background:var(--bg-card);color:var(--text-primary);"
               value="{{ now()->subDays(7)->toDateString() }}">

        <span style="color:var(--text-muted);font-size:13px;">to</span>

        <input type="date" id="rpt-to"
               style="padding:8px 12px;border:1.5px solid var(--border-color);border-radius:8px;font-size:13px;background:var(--bg-card);color:var(--text-primary);"
               value="{{ now()->toDateString() }}">

        <select id="rpt-preset"
                onchange="applyPreset(this.value)"
                style="padding:8px 12px;border:1.5px solid var(--border-color);border-radius:8px;font-size:13px;background:var(--bg-card);color:var(--text-primary);">
            <option value="">Custom</option>
            <option value="7" selected>Last 7 Days</option>
            <option value="30">Last 30 Days</option>
            <option value="90">Last 90 Days</option>
            <option value="365">Last Year</option>
        </select>

        <button onclick="generateReport()"
                style="background:#f93b1d;color:white;padding:9px 22px;border:none;border-radius:9px;font-size:13px;font-weight:700;cursor:pointer;display:flex;align-items:center;gap:7px;box-shadow:0 4px 14px rgba(249,59,29,0.3);transition:opacity .15s;">
            <i class="bi bi-bar-chart-line-fill"></i> Generate
        </button>

        <button onclick="printReport()"
                style="background:var(--bg-card);color:var(--text-primary);padding:9px 16px;border:1.5px solid var(--border-color);border-radius:9px;font-size:13px;font-weight:600;cursor:pointer;display:flex;align-items:center;gap:7px;transition:opacity .15s;">
            <i class="bi bi-printer"></i>
        </button>
    </div>
</div>

{{-- ══ LOADING STATE ══════════════════════════════════════════════════════ --}}
<div id="rpt-loading" style="display:none;text-align:center;padding:60px 20px;color:var(--text-muted);">
    <div style="font-size:36px;margin-bottom:12px;animation:rpt-spin 1s linear infinite;display:inline-block;">)</div>
    <div style="font-size:14px;font-weight:600;">Generating report...</div>
</div>

{{-- ══ REPORT CONTENT (hidden until generated) ══════════════════════════ --}}
<div id="rpt-content" style="display:none;">

    {{-- KPI Summary --}}
    <div class="row g-3 mb-3" id="rpt-kpis"></div>

    {{-- Charts row --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div style="background:var(--bg-card);border-radius:14px;padding:20px 24px;box-shadow:var(--shadow-card);border:1px solid var(--border-color);height:100%;">
                <div style="font-size:14px;font-weight:700;color:var(--text-primary);margin-bottom:16px;">
                    <i class="bi bi-graph-up" style="color:#1976d2;"></i> Daily Incident Trend
                </div>
                <canvas id="rpt-trend-chart" height="120"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div style="background:var(--bg-card);border-radius:14px;padding:20px 24px;box-shadow:var(--shadow-card);border:1px solid var(--border-color);height:100%;">
                <div style="font-size:14px;font-weight:700;color:var(--text-primary);margin-bottom:16px;">
                    <i class="bi bi-pie-chart-fill" style="color:#f39c12;"></i> By Type
                </div>
                <canvas id="rpt-type-chart" height="220"></canvas>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div style="background:var(--bg-card);border-radius:14px;padding:20px 24px;box-shadow:var(--shadow-card);border:1px solid var(--border-color);">
                <div style="font-size:14px;font-weight:700;color:var(--text-primary);margin-bottom:16px;">
                    <i class="bi bi-bar-chart-fill" style="color:#c62828;"></i> By Severity
                </div>
                <canvas id="rpt-sev-chart" height="160"></canvas>
            </div>
        </div>
        <div class="col-lg-6">
            <div style="background:var(--bg-card);border-radius:14px;padding:20px 24px;box-shadow:var(--shadow-card);border:1px solid var(--border-color);">
                <div style="font-size:14px;font-weight:700;color:var(--text-primary);margin-bottom:16px;">
                    <i class="bi bi-geo-alt-fill" style="color:#27ae60;"></i> Top Barangays
                </div>
                <canvas id="rpt-barangay-chart" height="160"></canvas>
            </div>
        </div>
    </div>

    {{-- Records Table --}}
    <div style="background:var(--bg-card);border-radius:14px;box-shadow:var(--shadow-card);border:1px solid var(--border-color);overflow:hidden;margin-bottom:24px;">
        <div style="padding:16px 24px;border-bottom:1px solid var(--border-color);display:flex;align-items:center;justify-content:space-between;">
            <div style="font-size:14px;font-weight:700;color:var(--text-primary);">
                <i class="bi bi-table" style="color:#3949ab;"></i> Incident Records
            </div>
            <span id="rpt-record-count" style="font-size:12px;color:var(--text-muted);"></span>
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;font-size:12px;">
                <thead>
                    <tr style="background:var(--bg-muted);">
                        <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);text-transform:uppercase;font-size:10px;letter-spacing:.5px;">Report ID</th>
                        <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);text-transform:uppercase;font-size:10px;letter-spacing:.5px;">Type</th>
                        <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);text-transform:uppercase;font-size:10px;letter-spacing:.5px;">Status</th>
                        <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);text-transform:uppercase;font-size:10px;letter-spacing:.5px;">Severity</th>
                        <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);text-transform:uppercase;font-size:10px;letter-spacing:.5px;">Barangay</th>
                        <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);text-transform:uppercase;font-size:10px;letter-spacing:.5px;">Reporter</th>
                        <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);text-transform:uppercase;font-size:10px;letter-spacing:.5px;">Date</th>
                        <th style="padding:10px 16px;text-align:left;font-weight:700;color:var(--text-muted);text-transform:uppercase;font-size:10px;letter-spacing:.5px;"></th>
                    </tr>
                </thead>
                <tbody id="rpt-table-body"></tbody>
            </table>
        </div>
    </div>

</div>

{{-- ══ EMPTY STATE ════════════════════════════════════════════════════════ --}}
<div id="rpt-empty" style="text-align:center;padding:80px 20px;color:var(--text-muted);">
    <div style="font-size:52px;margin-bottom:16px;">📊</div>
    <div style="font-size:16px;font-weight:700;color:var(--text-primary);margin-bottom:6px;">No report generated yet</div>
    <div style="font-size:13px;">Select a date range and click <strong>Generate</strong> to view analytics.</div>
</div>

<style>
@keyframes rpt-spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
@media print {
    nav, aside, .sidebar, header, .page-header, #rpt-loading, button { display:none !important; }
    #rpt-content { display:block !important; }
}
</style>

@endsection

@push('scripts')
<script>
let rptTrendChart = null, rptTypeChart = null, rptSevChart = null, rptBarangayChart = null;

// ── Preset date helper ────────────────────────────────────────────────────────
function applyPreset(days) {
    if (!days) return;
    const to   = new Date();
    const from = new Date();
    from.setDate(from.getDate() - parseInt(days));
    document.getElementById('rpt-from').value = from.toISOString().split('T')[0];
    document.getElementById('rpt-to').value   = to.toISOString().split('T')[0];
}

// ── Generate report ───────────────────────────────────────────────────────────
async function generateReport() {
    const from = document.getElementById('rpt-from').value;
    const to   = document.getElementById('rpt-to').value;

    if (!from || !to) { alert('Please select a date range.'); return; }

    // Show loading
    document.getElementById('rpt-loading').style.display  = 'block';
    document.getElementById('rpt-content').style.display  = 'none';
    document.getElementById('rpt-empty').style.display    = 'none';

    try {
        const baseUrl = '{{ url('/reports/data') }}';
        const url     = `${baseUrl}?from=${from}&to=${to}`;

        const res = await fetch(url, {
            method:  'GET',
            headers: {
                'Accept':           'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN':     document.querySelector('meta[name=csrf-token]')?.content ?? '',
            },
            cache: 'no-store',
        });

        // Try to parse JSON even on error so we can show the real message
        let data;
        const text = await res.text();
        try {
            data = JSON.parse(text);
        } catch (_) {
            throw new Error(`Server returned non-JSON (HTTP ${res.status}): ${text.substring(0, 200)}`);
        }

        if (!res.ok || !data.success) {
            throw new Error(data.error || data.message || `HTTP ${res.status}`);
        }

        renderReport(data);

        document.getElementById('rpt-loading').style.display = 'none';
        document.getElementById('rpt-content').style.display = 'block';

    } catch (e) {
        document.getElementById('rpt-loading').style.display = 'none';
        document.getElementById('rpt-empty').style.display   = 'block';
        alert('Failed to fetch report data. Please try again.\n\nError: ' + e.message);
        console.error('[Reports] Fetch error:', e);
    }
}

// ── Render everything ─────────────────────────────────────────────────────────
function renderReport(data) {
    renderKpis(data);
    renderTrendChart(data.byDate);
    renderTypeChart(data.byType);
    renderSevChart(data.bySeverity);
    renderBarangayChart(data.byBarangay);
    renderTable(data.records);
}

// ── KPI cards ─────────────────────────────────────────────────────────────────
function renderKpis(data) {
    const rate = data.total > 0 ? Math.round((data.resolved / data.total) * 100) : 0;
    const kpis = [
        { label:'Total Reports',   value: data.total,    icon:'bi-clipboard2-data-fill',    color:'#1976d2', bg:'#e3f2fd' },
        { label:'Active / Pending',value: data.active,   icon:'bi-lightning-charge-fill',   color:'#f93b1d', bg:'#fce4ec' },
        { label:'Resolved',        value: data.resolved, icon:'bi-check-circle-fill',        color:'#27ae60', bg:'#e8f5e9' },
        { label:'Critical',        value: data.critical, icon:'bi-exclamation-octagon-fill', color:'#f57c00', bg:'#fff3e0' },
    ];
    document.getElementById('rpt-kpis').innerHTML = kpis.map(k => `
        <div class="col-lg-3 col-sm-6">
            <div style="background:var(--bg-card);border-radius:14px;padding:20px;box-shadow:var(--shadow-card);border:1px solid var(--border-color);display:flex;align-items:center;gap:14px;">
                <div style="width:48px;height:48px;background:${k.bg};border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi ${k.icon}" style="font-size:22px;color:${k.color};"></i>
                </div>
                <div>
                    <div style="font-size:32px;font-weight:900;color:${k.color};line-height:1;">${k.value}</div>
                    <div style="font-size:12px;font-weight:600;color:var(--text-muted);">${k.label}</div>
                </div>
            </div>
        </div>
    `).join('') + `
        <div class="col-lg-12">
            <div style="background:var(--bg-card);border-radius:12px;padding:12px 20px;border:1px solid var(--border-color);font-size:12px;color:var(--text-muted);">
                📅 Report period: <strong style="color:var(--text-primary);">${data.from}</strong> → <strong style="color:var(--text-primary);">${data.to}</strong>
                &nbsp;·&nbsp; Resolution rate: <strong style="color:#27ae60;">${rate}%</strong>
            </div>
        </div>`;
}

// ── Trend line chart ──────────────────────────────────────────────────────────
function renderTrendChart(byDate) {
    if (rptTrendChart) rptTrendChart.destroy();
    rptTrendChart = new Chart(document.getElementById('rpt-trend-chart'), {
        type: 'line',
        data: {
            labels:   Object.keys(byDate),
            datasets: [{
                label: 'Incidents',
                data:  Object.values(byDate),
                borderColor: '#f93b1d',
                backgroundColor: 'rgba(249,59,29,0.08)',
                borderWidth: 2.5,
                pointRadius: 4,
                pointBackgroundColor: '#f93b1d',
                fill: true,
                tension: 0.35,
            }]
        },
        options: {
            responsive: true,
            plugins: { legend:{ display:false }, tooltip:{ backgroundColor:'#1a2035', padding:10, cornerRadius:8 }},
            scales: {
                y: { beginAtZero:true, ticks:{ stepSize:1, font:{size:11} }, grid:{ color:'#f0f2f7' }},
                x: { ticks:{ font:{size:10} }, grid:{ display:false }}
            }
        }
    });
}

// ── Type doughnut ─────────────────────────────────────────────────────────────
function renderTypeChart(byType) {
    if (rptTypeChart) rptTypeChart.destroy();
    const labels = { fire:'🔥 Fire', flood:'🌊 Flood', crime:'🚔 Crime', medical:'🚑 Medical', accident:'🚗 Accident', sos:'🆘 SOS', shake:'🆘 Shake', bubble_sos:'🆘 Bubble SOS', other:'⚡ Other' };
    const colors = ['#e53935','#1976d2','#6d4c41','#e91e63','#f57c00','#c62828','#c62828','#8e44ad','#9098b1'];
    rptTypeChart = new Chart(document.getElementById('rpt-type-chart'), {
        type: 'doughnut',
        data: {
            labels:   Object.keys(byType).map(k => labels[k] || k),
            datasets: [{ data: Object.values(byType), backgroundColor: colors, borderWidth: 3, borderColor:'#fff', hoverOffset:8 }]
        },
        options: { responsive:true, cutout:'60%', plugins:{ legend:{ position:'bottom', labels:{ font:{size:11}, padding:10, usePointStyle:true }}, tooltip:{ backgroundColor:'#1a2035', padding:10, cornerRadius:8 }}}
    });
}

// ── Severity bar ──────────────────────────────────────────────────────────────
function renderSevChart(bySev) {
    if (rptSevChart) rptSevChart.destroy();
    const order  = ['critical','high','medium','low'];
    const colors = { critical:'#c62828', high:'#f57c00', medium:'#fbc02d', low:'#388e3c' };
    rptSevChart = new Chart(document.getElementById('rpt-sev-chart'), {
        type: 'bar',
        data: {
            labels:   order.map(k => k.charAt(0).toUpperCase()+k.slice(1)),
            datasets: [{ data: order.map(k => bySev[k]||0), backgroundColor: order.map(k=>colors[k]), borderRadius:8, borderSkipped:false, barThickness:44 }]
        },
        options: { responsive:true, plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1a2035',padding:10,cornerRadius:8}}, scales:{ y:{beginAtZero:true,ticks:{stepSize:1,font:{size:11}},grid:{color:'#f0f2f7'}}, x:{grid:{display:false},ticks:{font:{size:12,weight:'600'}}}}}
    });
}

// ── Barangay horizontal bar ───────────────────────────────────────────────────
function renderBarangayChart(byBarangay) {
    if (rptBarangayChart) rptBarangayChart.destroy();
    rptBarangayChart = new Chart(document.getElementById('rpt-barangay-chart'), {
        type: 'bar',
        data: {
            labels:   Object.keys(byBarangay),
            datasets: [{ data: Object.values(byBarangay), backgroundColor:'#1976d2', borderRadius:6, borderSkipped:false, barThickness:18 }]
        },
        options: {
            indexAxis: 'y',
            responsive:true,
            plugins:{ legend:{display:false}, tooltip:{backgroundColor:'#1a2035',padding:10,cornerRadius:8}},
            scales:{ x:{beginAtZero:true,ticks:{stepSize:1,font:{size:11}},grid:{color:'#f0f2f7'}}, y:{grid:{display:false},ticks:{font:{size:11}}}}
        }
    });
}

// ── Records table ─────────────────────────────────────────────────────────────
function renderTable(records) {
    const typeEmojis = { fire:'🔥', flood:'🌊', crime:'🚔', medical:'🚑', accident:'🚗', sos:'🆘', shake:'🆘', bubble_sos:'🆘', other:'⚡' };
    const sevColors  = { critical:'#c62828', high:'#f57c00', medium:'#f9a825', low:'#388e3c' };
    const stColors   = { active:'#f57c00', pending:'#f9a825', resolved:'#27ae60' };

    document.getElementById('rpt-record-count').textContent = `${records.length} records`;
    document.getElementById('rpt-table-body').innerHTML = records.length === 0
        ? `<tr><td colspan="8" style="padding:40px;text-align:center;color:var(--text-muted);">No records in this period</td></tr>`
        : records.map(r => {
            const sc  = sevColors[r.severity] || '#9098b1';
            const stc = stColors[r.status]    || '#9098b1';
            const ic  = typeEmojis[r.type]    || '⚡';
            return `<tr style="border-bottom:1px solid var(--border-color);">
                <td style="padding:10px 16px;color:var(--text-muted);font-family:monospace;font-size:11px;">${r.id.substring(0,18)}…</td>
                <td style="padding:10px 16px;"><span style="display:inline-flex;align-items:center;gap:5px;font-weight:600;color:var(--text-primary);">${ic} ${r.type.charAt(0).toUpperCase()+r.type.slice(1)}</span></td>
                <td style="padding:10px 16px;"><span style="padding:2px 10px;border-radius:10px;font-size:10px;font-weight:700;background:${stc}22;color:${stc};">${r.status.toUpperCase()}</span></td>
                <td style="padding:10px 16px;"><span style="padding:2px 10px;border-radius:10px;font-size:10px;font-weight:700;background:${sc}22;color:${sc};">${r.severity.toUpperCase()}</span></td>
                <td style="padding:10px 16px;color:var(--text-primary);">${r.barangay}</td>
                <td style="padding:10px 16px;color:var(--text-muted);">${r.user_name}</td>
                <td style="padding:10px 16px;color:var(--text-muted);white-space:nowrap;">${r.created_at}</td>
                <td style="padding:10px 16px;">
                    <a href="/emergencies/${r.label}/${r.id}"
                       style="color:#f93b1d;font-size:11px;font-weight:700;text-decoration:none;">View →</a>
                </td>
            </tr>`;
        }).join('');
}

// ── Print ─────────────────────────────────────────────────────────────────────
function printReport() {
    window.print();
}

// ── Auto-generate on page load with default 7-day range ──────────────────────
document.addEventListener('DOMContentLoaded', () => {
    applyPreset('7');
    generateReport();
});
</script>
@endpush
