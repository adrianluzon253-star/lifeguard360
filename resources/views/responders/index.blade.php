@extends('layouts.app')

@section('title', 'Responders')
@section('page-title', 'Responders')
@section('page-subtitle', 'Manage emergency response personnel')

@section('content')

{{-- ── Stat Cards ────────────────────────────────────────────────────── --}}
<div class="row g-3 mb-4">
    <div class="col-lg-3 col-sm-6">
        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.07); display:flex; align-items:center; gap:16px;">
            <div style="width:52px;height:52px;background:#e8eaf6;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">👥</div>
            <div>
                <div style="font-size:11px;color:#9098b1;font-weight:600;text-transform:uppercase;">Total</div>
                <div style="font-size:28px;font-weight:700;color:#1a2035;line-height:1.1;">{{ $stats['total'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.07); display:flex; align-items:center; gap:16px;">
            <div style="width:52px;height:52px;background:#e8f5e9;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">🟢</div>
            <div>
                <div style="font-size:11px;color:#9098b1;font-weight:600;text-transform:uppercase;">Available</div>
                <div style="font-size:28px;font-weight:700;color:#22c55e;line-height:1.1;">{{ $stats['available'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.07); display:flex; align-items:center; gap:16px;">
            <div style="width:52px;height:52px;background:#fff8e1;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">🟡</div>
            <div>
                <div style="font-size:11px;color:#9098b1;font-weight:600;text-transform:uppercase;">Responding</div>
                <div style="font-size:28px;font-weight:700;color:#f59e0b;line-height:1.1;">{{ $stats['responding'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-lg-3 col-sm-6">
        <div style="background:white; padding:20px; border-radius:12px; box-shadow:0 2px 8px rgba(0,0,0,.07); display:flex; align-items:center; gap:16px;">
            <div style="width:52px;height:52px;background:#fce4ec;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;">🔴</div>
            <div>
                <div style="font-size:11px;color:#9098b1;font-weight:600;text-transform:uppercase;">Off Duty</div>
                <div style="font-size:28px;font-weight:700;color:#9098b1;line-height:1.1;">{{ $stats['off_duty'] }}</div>
            </div>
        </div>
    </div>
</div>

{{-- ── Filters + Add Button ──────────────────────────────────────────── --}}
<div style="background:white;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);margin-bottom:24px;">
    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <form method="GET" action="{{ route('responders.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
            <input type="text" name="search" class="form-control form-control-sm"
                   style="width:200px;" placeholder="🔍 Name, badge, email..."
                   value="{{ request('search') }}">

            <select name="status" class="form-select form-select-sm" style="width:145px;">
                <option value="">All Statuses</option>
                <option value="available"  {{ request('status')=='available'  ? 'selected':'' }}>🟢 Available</option>
                <option value="responding" {{ request('status')=='responding' ? 'selected':'' }}>🟡 Responding</option>
                <option value="on_duty"    {{ request('status')=='on_duty'    ? 'selected':'' }}>🔵 On Duty</option>
                <option value="off_duty"   {{ request('status')=='off_duty'   ? 'selected':'' }}>🔴 Off Duty</option>
            </select>

            <select name="unit" class="form-select form-select-sm" style="width:130px;">
                <option value="">All Units</option>
                @foreach(['Police','Fire','Medical','Rescue'] as $unit)
                    <option value="{{ $unit }}" {{ request('unit')==$unit ? 'selected':'' }}>{{ $unit }}</option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-sm btn-primary px-3">Filter</button>

            @if(request()->hasAny(['search','status','unit']))
                <a href="{{ route('responders.index') }}" class="btn btn-sm btn-outline-secondary">✕ Clear</a>
            @endif
        </form>

        <a href="{{ route('responders.create') }}"
           style="background:#f93b1d;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;font-size:13px;font-weight:600;display:flex;align-items:center;gap:6px;white-space:nowrap;">
            <i class="bi bi-plus-lg"></i> Add New Responder
        </a>
    </div>
</div>

{{-- ── Table ─────────────────────────────────────────────────────────── --}}
<div style="background:white;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);overflow:hidden;">
    <div style="padding:20px 24px;border-bottom:1px solid #f0f2f7;display:flex;align-items:center;justify-content:space-between;">
        <h6 style="margin:0;font-size:15px;font-weight:700;color:#1a2035;">
            All Responders
            <span style="font-size:12px;font-weight:400;color:#9098b1;margin-left:8px;">({{ $responders->total() }} total)</span>
        </h6>
    </div>

    @if($responders->isEmpty())
        <div style="text-align:center;padding:60px 20px;color:#9098b1;">
            <div style="font-size:48px;margin-bottom:12px;">👤</div>
            <p style="font-size:15px;margin:0;">No responders found.</p>
            <a href="{{ route('responders.create') }}" style="color:#f93b1d;font-size:13px;">+ Add the first one</a>
        </div>
    @else
        <div style="overflow-x:auto;">
            <table style="width:100%;border-collapse:collapse;">
                <thead>
                    <tr style="background:#f8f9fa;">
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:left;">Unit</th>
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:left;">Name</th>
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:left;">Badge</th>
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:left;">Role</th>
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:left;">Status</th>
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:left;">Phone</th>
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:left;">Location</th>
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:left;">Assigned Emergency</th>
                        <th style="padding:13px 16px;font-size:11px;font-weight:700;color:#9098b1;text-transform:uppercase;text-align:center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($responders as $responder)
                    <tr style="border-top:1px solid #f0f2f7;transition:background .15s;" onmouseover="this.style.background='#fafbff'" onmouseout="this.style.background=''">
                        {{-- Unit --}}
                        <td style="padding:14px 16px;">
                            <span style="font-size:20px;" title="{{ $responder->unit }}">{{ $responder->unit_icon }}</span>
                            <span style="font-size:11px;color:#9098b1;display:block;margin-top:2px;">{{ $responder->unit }}</span>
                        </td>

                        {{-- Name --}}
                        <td style="padding:14px 16px;">
                            <div style="display:flex;align-items:center;gap:10px;">
                                <div style="width:36px;height:36px;background:linear-gradient(135deg,#f93b1d,#ea1e63);border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:13px;flex-shrink:0;">
                                    {{ strtoupper(substr($responder->name, 0, 1)) }}
                                </div>
                                <div>
                                    <strong style="color:#1a2035;font-size:13px;display:block;">{{ $responder->name }}</strong>
                                    @if($responder->email)
                                        <span style="font-size:11px;color:#9098b1;">{{ $responder->email }}</span>
                                    @endif
                                </div>
                            </div>
                        </td>

                        {{-- Badge --}}
                        <td style="padding:14px 16px;">
                            <code style="background:#f0f2f7;padding:3px 8px;border-radius:5px;font-size:12px;color:#566274;">{{ $responder->badge_number }}</code>
                        </td>

                        {{-- Role --}}
                        <td style="padding:14px 16px;font-size:13px;color:#566274;">
                            {{ $responder->role ?? '—' }}
                        </td>

                        {{-- Status --}}
                        <td style="padding:14px 16px;">
                            <div style="display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:20px;font-size:11px;font-weight:600;
                                background:{{ $responder->status === 'available' ? '#dcfce7' : ($responder->status === 'responding' ? '#fef9c3' : ($responder->status === 'on_duty' ? '#dbeafe' : '#f3f4f6')) }};
                                color:{{ $responder->status === 'available' ? '#15803d' : ($responder->status === 'responding' ? '#b45309' : ($responder->status === 'on_duty' ? '#1d4ed8' : '#6b7280')) }};">
                                <span style="width:7px;height:7px;border-radius:50%;background:{{ $responder->status_dot }};"></span>
                                {{ $responder->status_label }}
                            </div>

                            {{-- Quick status change --}}
                            <form action="{{ route('responders.status', $responder) }}" method="POST" style="margin-top:6px;">
                                @csrf @method('PATCH')
                                <select name="status" onchange="this.form.submit()"
                                    style="font-size:10px;padding:2px 6px;border:1px solid #e0e0e0;border-radius:5px;color:#566274;background:white;cursor:pointer;">
                                    <option value="available"  {{ $responder->status=='available'  ? 'selected':'' }}>🟢 Available</option>
                                    <option value="responding" {{ $responder->status=='responding' ? 'selected':'' }}>🟡 Responding</option>
                                    <option value="on_duty"    {{ $responder->status=='on_duty'    ? 'selected':'' }}>🔵 On Duty</option>
                                    <option value="off_duty"   {{ $responder->status=='off_duty'   ? 'selected':'' }}>🔴 Off Duty</option>
                                </select>
                            </form>
                        </td>

                        {{-- Phone --}}
                        <td style="padding:14px 16px;font-size:13px;color:#566274;">
                            {{ $responder->phone ?? '—' }}
                        </td>

                        {{-- Location --}}
                        <td style="padding:14px 16px;font-size:13px;color:#9098b1;">
                            @if($responder->location)
                                <i class="bi bi-geo-alt" style="color:#f93b1d;"></i> {{ $responder->location }}
                            @else
                                —
                            @endif
                        </td>

                        {{-- Assigned Emergency --}}
                        <td style="padding:14px 16px;">
                            @if($responder->assignedEmergency)
                                <span style="display:inline-flex;align-items:center;gap:5px;background:#fff0ee;color:#f93b1d;padding:4px 10px;border-radius:6px;font-size:11px;font-weight:600;">
                                    🚨 {{ Str::limit($responder->assignedEmergency->title, 25) }}
                                </span>
                            @else
                                <span style="color:#9098b1;font-size:12px;">None</span>
                            @endif
                        </td>

                        {{-- Actions --}}
                        <td style="padding:14px 16px;text-align:center;">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="{{ route('responders.show', $responder) }}"
                                   style="background:#e8eaf6;color:#3949ab;border:none;padding:7px 10px;border-radius:7px;font-size:12px;text-decoration:none;" title="View">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('responders.edit', $responder) }}"
                                   style="background:#e8f5e9;color:#2e7d32;border:none;padding:7px 10px;border-radius:7px;font-size:12px;text-decoration:none;" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('responders.destroy', $responder) }}" method="POST"
                                      onsubmit="return confirm('Remove {{ $responder->name }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        style="background:#fce4ec;color:#c62828;border:none;padding:7px 10px;border-radius:7px;font-size:12px;cursor:pointer;" title="Delete">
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
        @if($responders->hasPages())
            <div style="padding:16px 24px;border-top:1px solid #f0f2f7;display:flex;justify-content:flex-end;">
                {{ $responders->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        @endif
    @endif
</div>

@endsection
