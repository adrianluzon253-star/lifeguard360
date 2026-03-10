@extends('layouts.app')

@section('title', 'Report Emergency')
@section('page-title', 'Report Emergency')
@section('page-subtitle', 'Fill in the details below to report an emergency incident')

@push('styles')
<style>
/* ── Form Card ───────────────────────────────────────────── */
.fc {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 14px;
    box-shadow: var(--shadow-card);
    margin-bottom: 20px;
    overflow: hidden;
}
.fc-head {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border-color);
    background: var(--bg-muted2);
    display: flex;
    align-items: center;
    gap: 12px;
}
.fc-head-icon {
    width: 34px; height: 34px;
    border-radius: 9px;
    background: rgba(249,59,29,0.12);
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; flex-shrink: 0;
}
.fc-head-title {
    font-size: 14px;
    font-weight: 700;
    color: var(--text-primary);
    margin: 0;
}
.fc-head-sub {
    font-size: 11px;
    color: var(--text-muted);
    margin-left: auto;
    font-weight: 500;
}
.fc-body { padding: 22px; }

/* ── Labels ─────────────────────────────────────────────── */
.f-label {
    display: block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    color: var(--text-secondary);
    margin-bottom: 6px;
}
.f-label .req { color: var(--accent); margin-left: 2px; }

/* ── Inputs ─────────────────────────────────────────────── */
.f-input {
    display: block;
    width: 100%;
    padding: 10px 13px;
    background: var(--bg-input);
    border: 1.5px solid var(--border-input);
    border-radius: 9px;
    font-size: 13px;
    color: var(--text-primary);
    outline: none;
    transition: border-color .2s, box-shadow .2s;
    font-family: inherit;
}
.f-input:focus {
    border-color: var(--accent);
    box-shadow: 0 0 0 3px rgba(249,59,29,0.1);
}
.f-input::placeholder { color: var(--text-faint); }
select.f-input { cursor: pointer; }
textarea.f-input { resize: vertical; min-height: 110px; }
.f-hint  { font-size: 11px; color: var(--text-muted); margin-top: 5px; }
.f-error { font-size: 11px; color: #e53935; margin-top: 5px; font-weight: 600; }

/* ── Drop Zone ──────────────────────────────────────────── */
.drop-zone {
    border: 2px dashed var(--border-input);
    border-radius: 11px;
    padding: 32px 20px;
    text-align: center;
    cursor: pointer;
    background: var(--bg-muted2);
    transition: border-color .2s, background .2s;
}
.drop-zone:hover, .drop-zone.over {
    border-color: var(--accent);
    background: rgba(249,59,29,0.04);
}
.drop-zone-icon { font-size: 32px; color: var(--text-faint); margin-bottom: 8px; }
.drop-zone-title { font-size: 13px; font-weight: 600; color: var(--text-secondary); margin-bottom: 3px; }
.drop-zone-sub   { font-size: 12px; color: var(--text-muted); }

/* ── Image Previews ─────────────────────────────────────── */
.img-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(100px,1fr));
    gap: 10px;
    margin-top: 14px;
}
.img-item {
    position: relative;
    border-radius: 9px;
    overflow: hidden;
    border: 1.5px solid var(--border-color);
    aspect-ratio: 1;
    background: var(--bg-muted);
}
.img-item img { width:100%; height:100%; object-fit:cover; display:block; }
.img-remove {
    position: absolute; top: 4px; right: 4px;
    width: 20px; height: 20px;
    background: rgba(229,57,53,.85);
    color: #fff; border: none; border-radius: 50%;
    font-size: 10px; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: opacity .2s;
}
.img-item:hover .img-remove { opacity: 1; }

/* ── Responder Cards ────────────────────────────────────── */
.resp-card {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 15px;
    border: 1.5px solid var(--border-input);
    border-radius: 11px;
    cursor: pointer;
    background: var(--bg-card);
    transition: border-color .2s, background .2s;
    margin-bottom: 0;
}
.resp-card:hover { border-color: var(--accent); background: var(--bg-hover); }
.resp-card.checked {
    border-color: var(--accent);
    background: rgba(249,59,29,0.06);
}
.resp-avatar {
    width: 38px; height: 38px;
    border-radius: 9px;
    background: var(--bg-muted);
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; flex-shrink: 0;
}
.resp-name { font-size: 13px; font-weight: 700; color: var(--text-primary); margin-bottom: 2px; }
.resp-meta { font-size: 11px; color: var(--text-muted); }
.resp-status {
    font-size: 10px; font-weight: 700;
    padding: 2px 8px; border-radius: 20px;
    background: rgba(39,174,96,.12);
    color: #27ae60;
    display: inline-block; margin-top: 3px;
}
.no-resp-box {
    background: rgba(249,168,37,.08);
    border: 1px solid rgba(249,168,37,.3);
    border-radius: 10px; padding: 14px 18px;
    font-size: 13px; color: #f57f17;
    display: flex; align-items: center; gap: 8px;
}

/* ── Status Radio Cards ─────────────────────────────────── */
.status-card {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 13px 16px;
    border: 1.5px solid var(--border-input);
    border-radius: 11px;
    cursor: pointer;
    background: var(--bg-card);
    transition: border-color .2s, background .2s;
    margin-bottom: 10px;
}
.status-card:last-child { margin-bottom: 0; }
.status-card:hover { background: var(--bg-hover); }
.status-card.sel-active   { border-color: #e53935; background: rgba(229,57,53,.06); }
.status-card.sel-pending  { border-color: #f9a825; background: rgba(249,168,37,.06); }
.status-card.sel-resolved { border-color: #27ae60; background: rgba(39,174,96,.06); }
.s-dot { width: 11px; height: 11px; border-radius: 50%; flex-shrink: 0; }
.s-title { font-size: 13px; font-weight: 700; color: var(--text-primary); margin-bottom: 2px; }
.s-desc  { font-size: 11px; color: var(--text-muted); }

/* ── Buttons ────────────────────────────────────────────── */
.btn-primary-custom {
    padding: 12px 28px;
    background: var(--accent);
    color: #fff; border: none;
    border-radius: 10px;
    font-size: 13px; font-weight: 700;
    cursor: pointer;
    display: inline-flex; align-items: center; gap: 8px;
    box-shadow: 0 4px 14px rgba(249,59,29,0.3);
    transition: transform .15s, box-shadow .15s, opacity .15s;
    font-family: inherit;
    text-decoration: none;
}
.btn-primary-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(249,59,29,0.4);
    color: #fff; opacity: .95;
}
.btn-ghost-custom {
    padding: 12px 24px;
    background: var(--bg-muted);
    color: var(--text-secondary);
    border: 1.5px solid var(--border-input);
    border-radius: 10px;
    font-size: 13px; font-weight: 700;
    display: inline-flex; align-items: center; gap: 8px;
    text-decoration: none;
    transition: background .2s, color .2s;
    font-family: inherit; cursor: pointer;
}
.btn-ghost-custom:hover { background: var(--bg-hover); color: var(--text-primary); }

/* ── Alert boxes ────────────────────────────────────────── */
.alert-err {
    background: rgba(229,57,53,.08);
    border: 1px solid rgba(229,57,53,.22);
    border-radius: 11px; padding: 14px 18px; margin-bottom: 18px;
}
.alert-err h6 { color: #c62828; font-size: 13px; font-weight: 700; margin-bottom: 7px; }
.alert-err li { font-size: 12px; color: #e53935; }
.alert-ok {
    background: rgba(39,174,96,.08);
    border: 1px solid rgba(39,174,96,.22);
    border-radius: 11px; padding: 12px 18px; margin-bottom: 18px;
    font-size: 13px; color: #27ae60; font-weight: 600;
    display: flex; align-items: center; gap: 8px;
}
</style>
@endpush

@section('content')

{{-- Alerts --}}
@if ($errors->any())
<div class="alert-err">
    <h6><i class="bi bi-exclamation-triangle-fill me-2"></i>Please fix the following errors:</h6>
    <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif
@if (session('success'))
<div class="alert-ok"><i class="bi bi-check-circle-fill"></i>{{ session('success') }}</div>
@endif

<form action="{{ route('emergencies.store') }}" method="POST" enctype="multipart/form-data">
@csrf

{{-- ── 1. Classification ───────────────────────────────── --}}
<div class="fc">
    <div class="fc-head">
        <div class="fc-head-icon">📋</div>
        <h5 class="fc-head-title">Incident Classification</h5>
    </div>
    <div class="fc-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="f-label">Emergency Type <span class="req">*</span></label>
                <select name="type" class="f-input" required>
                    <option value="">— Select Type —</option>
                    @foreach(['fire'=>'🔥 Fire','flood'=>'🌊 Flood','crime'=>'🚔 Crime','medical'=>'🚑 Medical','gas_leak'=>'⚠️ Gas Leak','hostage'=>'🚨 Hostage','accident'=>'🚗 Accident','earthquake'=>'🌍 Earthquake'] as $v=>$l)
                        <option value="{{ $v }}" {{ old('type')==$v?'selected':'' }}>{{ $l }}</option>
                    @endforeach
                </select>
                @error('type')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="f-label">Severity Level <span class="req">*</span></label>
                <select name="severity" class="f-input" required>
                    <option value="">— Select Severity —</option>
                    <option value="low"      {{ old('severity')=='low'      ?'selected':'' }}>🟢 Low — Minor, limited impact</option>
                    <option value="medium"   {{ old('severity')=='medium'   ?'selected':'' }}>🟡 Medium — Moderate, needs attention</option>
                    <option value="high"     {{ old('severity')=='high'     ?'selected':'' }}>🔴 High — Serious, urgent response</option>
                    <option value="critical" {{ old('severity')=='critical' ?'selected':'' }}>⛔ Critical — Life-threatening</option>
                </select>
                @error('severity')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

{{-- ── 2. Incident Details ─────────────────────────────── --}}
<div class="fc">
    <div class="fc-head">
        <div class="fc-head-icon">🔍</div>
        <h5 class="fc-head-title">Incident Details</h5>
    </div>
    <div class="fc-body">
        <div class="mb-3">
            <label class="f-label">Incident Title <span class="req">*</span></label>
            <input type="text" name="title" class="f-input" maxlength="255" required
                   placeholder="Brief title of the incident" value="{{ old('title') }}"
                   oninput="document.getElementById('tc').textContent=this.value.length">
            <div class="f-hint"><span id="tc">{{ strlen(old('title','')) }}</span>/255 characters</div>
            @error('title')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="f-label">Location <span class="req">*</span></label>
            <input type="text" name="location" class="f-input" maxlength="255" required
                   placeholder="Street address or location name" value="{{ old('location') }}">
            @error('location')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
        </div>
        <div>
            <label class="f-label">Description <span class="req">*</span></label>
            <textarea name="description" class="f-input" maxlength="2000" required rows="5"
                      placeholder="Detailed description of the emergency incident..."
                      oninput="document.getElementById('dc').textContent=this.value.length">{{ old('description') }}</textarea>
            <div class="f-hint"><span id="dc">{{ strlen(old('description','')) }}</span>/2000 characters</div>
            @error('description')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
        </div>
    </div>
</div>

{{-- ── 3. GPS Coordinates ──────────────────────────────── --}}
<div class="fc">
    <div class="fc-head">
        <div class="fc-head-icon">📍</div>
        <h5 class="fc-head-title">Geographic Location</h5>
        <span class="fc-head-sub">Optional — for map pinning</span>
    </div>
    <div class="fc-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="f-label">Latitude</label>
                <input type="number" name="latitude" class="f-input"
                       step="0.00000001" min="-90" max="90"
                       placeholder="-90 to 90" value="{{ old('latitude') }}">
                @error('latitude')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="f-label">Longitude</label>
                <input type="number" name="longitude" class="f-input"
                       step="0.00000001" min="-180" max="180"
                       placeholder="-180 to 180" value="{{ old('longitude') }}">
                @error('longitude')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
            </div>
        </div>
    </div>
</div>

{{-- ── 4. Photo Evidence ───────────────────────────────── --}}
<div class="fc">
    <div class="fc-head">
        <div class="fc-head-icon">📸</div>
        <h5 class="fc-head-title">Photo Evidence</h5>
        <span class="fc-head-sub">Up to 5 images · max 5MB each</span>
    </div>
    <div class="fc-body">
        <div class="drop-zone" id="dz">
            <div class="drop-zone-icon"><i class="bi bi-cloud-arrow-up-fill"></i></div>
            <div class="drop-zone-title">Drag &amp; drop images here</div>
            <div class="drop-zone-sub">or click to browse files</div>
            <input type="file" name="images[]" id="imgInput" multiple
                   accept="image/jpeg,image/png,image/gif,image/webp" style="display:none">
        </div>
        <div class="img-grid" id="imgGrid"></div>
        <div class="f-hint mt-2">
            <i class="bi bi-images me-1"></i><span id="imgCount">0</span> image(s) selected
        </div>
        @error('images.*')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
    </div>
</div>

{{-- ── 5. Responder Assignment ─────────────────────────── --}}
<div class="fc">
    <div class="fc-head">
        <div class="fc-head-icon">👥</div>
        <h5 class="fc-head-title">Responder Assignment</h5>
        <span class="fc-head-sub">Optional</span>
    </div>
    <div class="fc-body">
        @if ($responders->isEmpty())
            <div class="no-resp-box">
                <i class="bi bi-exclamation-triangle-fill"></i>
                No available responders at this time.
            </div>
        @else
            @php $unitIcons=['Police'=>'👮','Fire'=>'🚒','Medical'=>'🚑','Rescue'=>'🛟']; @endphp
            <div class="row g-2">
                @foreach ($responders as $r)
                <div class="col-md-6">
                    <label class="resp-card" id="rc-{{$r->id}}">
                        <input type="checkbox" name="responder_ids[]" value="{{$r->id}}"
                               style="accent-color:var(--accent);width:15px;height:15px;flex-shrink:0;"
                               onchange="this.closest('.resp-card').classList.toggle('checked',this.checked)">
                        <div class="resp-avatar">{{ $unitIcons[$r->unit] ?? '👤' }}</div>
                        <div style="min-width:0;flex:1;">
                            <div class="resp-name">{{ $r->name }}</div>
                            <div class="resp-meta">{{ $r->unit }} · {{ $r->badge_number }}</div>
                            <span class="resp-status">{{ ucfirst($r->status) }}</span>
                        </div>
                    </label>
                </div>
                @endforeach
            </div>
        @endif
        @error('responder_ids')<div class="f-error mt-2"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
    </div>
</div>

{{-- ── 6. Initial Status ───────────────────────────────── --}}
<div class="fc">
    <div class="fc-head">
        <div class="fc-head-icon">⚙️</div>
        <h5 class="fc-head-title">Initial Status</h5>
    </div>
    <div class="fc-body">
        @foreach([
            'active'   => ['dot'=>'#e53935','emoji'=>'🔴','title'=>'Active',  'desc'=>'Emergency is currently active and in progress'],
            'pending'  => ['dot'=>'#f9a825','emoji'=>'🟡','title'=>'Pending', 'desc'=>'Awaiting responder assignment or confirmation'],
            'resolved' => ['dot'=>'#27ae60','emoji'=>'🟢','title'=>'Resolved','desc'=>'Emergency has already been resolved'],
        ] as $val => $s)
        <label class="status-card {{ old('status','active')==$val ? 'sel-'.$val : '' }}" id="sl-{{$val}}">
            <input type="radio" name="status" value="{{$val}}"
                   {{ old('status','active')==$val ? 'checked' : '' }}
                   style="accent-color:{{$s['dot']}};width:15px;height:15px;"
                   onchange="selectStatus('{{$val}}')">
            <div class="s-dot" style="background:{{$s['dot']}};"></div>
            <div>
                <div class="s-title">{{ $s['emoji'] }} {{ $s['title'] }}</div>
                <div class="s-desc">{{ $s['desc'] }}</div>
            </div>
        </label>
        @endforeach
        @error('status')<div class="f-error"><i class="bi bi-exclamation-circle me-1"></i>{{ $message }}</div>@enderror
    </div>
</div>

{{-- ── Actions ─────────────────────────────────────────── --}}
<div class="d-flex align-items-center gap-3 pb-2">
    <button type="submit" class="btn-primary-custom">
        <i class="bi bi-send-fill"></i> Report Emergency
    </button>
    <a href="{{ route('emergencies.index') }}" class="btn-ghost-custom">
        <i class="bi bi-x-lg"></i> Cancel
    </a>
</div>

</form>
@endsection

@push('scripts')
<script>
const dz       = document.getElementById('dz');
const imgInput = document.getElementById('imgInput');
const imgGrid  = document.getElementById('imgGrid');
const imgCount = document.getElementById('imgCount');

dz.addEventListener('click', () => imgInput.click());
dz.addEventListener('dragover',  e => { e.preventDefault(); dz.classList.add('over'); });
dz.addEventListener('dragleave', () => dz.classList.remove('over'));
dz.addEventListener('drop', e => {
    e.preventDefault(); dz.classList.remove('over');
    imgInput.files = e.dataTransfer.files;
    renderPreviews();
});
imgInput.addEventListener('change', renderPreviews);

function renderPreviews() {
    imgGrid.innerHTML = '';
    const files = Array.from(imgInput.files).slice(0, 5);
    imgCount.textContent = files.length;
    files.forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const item = document.createElement('div');
            item.className = 'img-item';
            item.innerHTML = `<img src="${e.target.result}" alt="preview">
                <button type="button" class="img-remove"
                    onclick="this.closest('.img-item').remove();
                    document.getElementById('imgCount').textContent=
                    document.querySelectorAll('.img-item').length">✕</button>`;
            imgGrid.appendChild(item);
        };
        reader.readAsDataURL(file);
    });
}

function selectStatus(val) {
    document.querySelectorAll('.status-card').forEach(c =>
        c.classList.remove('sel-active','sel-pending','sel-resolved'));
    document.getElementById('sl-' + val)?.classList.add('sel-' + val);
}
</script>
@endpush
