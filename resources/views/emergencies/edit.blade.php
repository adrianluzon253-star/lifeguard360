@extends('layouts.app')

@section('title', 'Edit Emergency')
@section('page-title', 'Edit Emergency')
@section('page-subtitle', 'Update emergency incident details')

@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="form-card">
            <h6 class="mb-4" style="font-size:16px; font-weight:700; color:#1a2035;">
                <i class="bi bi-pencil-square text-primary me-2"></i>Edit Emergency: {{ $emergency->title }}
            </h6>

            <form action="{{ route('emergencies.update', $emergency) }}" method="POST">
                @csrf @method('PUT')

                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $emergency->title) }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                            @foreach([
                                'fire'=>'🔥 Fire','flood'=>'🌊 Flood','crime'=>'🚔 Crime',
                                'medical'=>'🚑 Medical','gas_leak'=>'⚠️ Gas Leak',
                                'hostage'=>'🚨 Hostage','accident'=>'🚗 Accident','earthquake'=>'🌍 Earthquake',
                            ] as $val => $label)
                                <option value="{{ $val }}" {{ old('type',$emergency->type)==$val ? 'selected':'' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">Location <span class="text-danger">*</span></label>
                        <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
                               value="{{ old('location', $emergency->location) }}" required>
                        @error('location') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Severity <span class="text-danger">*</span></label>
                        <select name="severity" class="form-select @error('severity') is-invalid @enderror" required>
                            @foreach(['low','medium','high','critical'] as $sev)
                                <option value="{{ $sev }}" {{ old('severity',$emergency->severity)==$sev ? 'selected':'' }}>
                                    {{ ucfirst($sev) }}
                                </option>
                            @endforeach
                        </select>
                        @error('severity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach(['active','pending','resolved'] as $st)
                                <option value="{{ $st }}" {{ old('status',$emergency->status)==$st ? 'selected':'' }}>
                                    {{ ucfirst($st) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4">{{ old('description', $emergency->description) }}</textarea>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i> Update Emergency
                    </button>
                    <a href="{{ route('emergencies.index') }}" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection