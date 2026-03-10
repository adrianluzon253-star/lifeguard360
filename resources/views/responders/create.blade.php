@extends('layouts.app')

@section('title', 'Add Responder')
@section('page-title', 'Add Responder')
@section('page-subtitle', 'Register a new emergency response personnel')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div style="background:white;padding:30px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);">
            <h6 style="font-size:16px;font-weight:700;color:#1a2035;margin-bottom:24px;">
                <i class="bi bi-person-plus-fill" style="color:#f93b1d;margin-right:8px;"></i>New Responder
            </h6>

            <form action="{{ route('responders.store') }}" method="POST">
                @csrf
                <div class="row g-3">

                    {{-- Name --}}
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}" placeholder="e.g. John Martinez" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Badge --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Badge Number <span class="text-danger">*</span></label>
                        <input type="text" name="badge_number"
                               class="form-control @error('badge_number') is-invalid @enderror"
                               value="{{ old('badge_number') }}" placeholder="P-1001" required>
                        @error('badge_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Unit --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                        <select name="unit" class="form-select @error('unit') is-invalid @enderror" required>
                            <option value="">Select unit</option>
                            @foreach(['Police' => '👮 Police', 'Fire' => '🚒 Fire', 'Medical' => '🚑 Medical', 'Rescue' => '🛟 Rescue'] as $val => $label)
                                <option value="{{ $val }}" {{ old('unit')==$val ? 'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('unit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Role --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Role</label>
                        <input type="text" name="role"
                               class="form-control"
                               value="{{ old('role') }}" placeholder="e.g. Paramedic, Officer">
                    </div>

                    {{-- Status --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="available"  {{ old('status','available')=='available'  ? 'selected':'' }}>🟢 Available</option>
                            <option value="responding" {{ old('status')=='responding' ? 'selected':'' }}>🟡 Responding</option>
                            <option value="on_duty"    {{ old('status')=='on_duty'    ? 'selected':'' }}>🔵 On Duty</option>
                            <option value="off_duty"   {{ old('status')=='off_duty'   ? 'selected':'' }}>🔴 Off Duty</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Phone --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone') }}" placeholder="e.g. 555-1001">
                    </div>

                    {{-- Email --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}" placeholder="responder@example.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    {{-- Password --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Password <span style="font-size:11px;color:#9098b1;">(optional)</span></label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Leave blank if not needed">
                    </div>

                    {{-- Location --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Current Location</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location') }}" placeholder="e.g. Station A">
                    </div>

                    {{-- Assigned Emergency --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Assign to Emergency <span style="font-size:11px;color:#9098b1;">(optional)</span></label>
                        <select name="assigned_emergency_id" class="form-select">
                            <option value="">— None —</option>
                            @foreach($emergencies as $emergency)
                                <option value="{{ $emergency->id }}" {{ old('assigned_emergency_id')==$emergency->id ? 'selected':'' }}>
                                    {{ $emergency->type_icon }} {{ $emergency->title }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Assigning will auto-set status to "Responding"</small>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit"
                        style="background:#f93b1d;color:white;border:none;padding:11px 24px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                        <i class="bi bi-person-plus me-1"></i> Add Responder
                    </button>
                    <a href="{{ route('responders.index') }}"
                       style="background:#f0f2f7;color:#566274;padding:11px 24px;border-radius:8px;font-size:14px;font-weight:600;text-decoration:none;">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection