@extends('layouts.app')

@section('title', 'Edit Responder')
@section('page-title', 'Edit Responder')
@section('page-subtitle', 'Update responder information')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div style="background:white;padding:30px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,.07);">
            <h6 style="font-size:16px;font-weight:700;color:#1a2035;margin-bottom:24px;">
                <i class="bi bi-pencil-square" style="color:#1976d2;margin-right:8px;"></i>Edit: {{ $responder->name }}
            </h6>

            <form action="{{ route('responders.update', $responder) }}" method="POST">
                @csrf @method('PUT')
                <div class="row g-3">

                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $responder->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Badge Number <span class="text-danger">*</span></label>
                        <input type="text" name="badge_number"
                               class="form-control @error('badge_number') is-invalid @enderror"
                               value="{{ old('badge_number', $responder->badge_number) }}" required>
                        @error('badge_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Unit <span class="text-danger">*</span></label>
                        <select name="unit" class="form-select" required>
                            @foreach(['Police' => '👮 Police', 'Fire' => '🚒 Fire', 'Medical' => '🚑 Medical', 'Rescue' => '🛟 Rescue'] as $val => $label)
                                <option value="{{ $val }}" {{ old('unit', $responder->unit)==$val ? 'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Role</label>
                        <input type="text" name="role" class="form-control"
                               value="{{ old('role', $responder->role) }}" placeholder="e.g. Paramedic">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select" required>
                            <option value="available"  {{ old('status',$responder->status)=='available'  ? 'selected':'' }}>🟢 Available</option>
                            <option value="responding" {{ old('status',$responder->status)=='responding' ? 'selected':'' }}>🟡 Responding</option>
                            <option value="on_duty"    {{ old('status',$responder->status)=='on_duty'    ? 'selected':'' }}>🔵 On Duty</option>
                            <option value="off_duty"   {{ old('status',$responder->status)=='off_duty'   ? 'selected':'' }}>🔴 Off Duty</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $responder->phone) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $responder->email) }}">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">New Password <span style="font-size:11px;color:#9098b1;">(leave blank to keep)</span></label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Only fill to change">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Current Location</label>
                        <input type="text" name="location" class="form-control"
                               value="{{ old('location', $responder->location) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Assigned Emergency</label>
                        <select name="assigned_emergency_id" class="form-select">
                            <option value="">— None —</option>
                            @foreach($emergencies as $emergency)
                                <option value="{{ $emergency->id }}"
                                    {{ old('assigned_emergency_id', $responder->assigned_emergency_id)==$emergency->id ? 'selected':'' }}>
                                    {{ $emergency->type_icon }} {{ $emergency->title }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted">Assigning auto-sets status to "Responding"; removing auto-sets to "Available"</small>
                    </div>

                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit"
                        style="background:#1976d2;color:white;border:none;padding:11px 24px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">
                        <i class="bi bi-save me-1"></i> Update Responder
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