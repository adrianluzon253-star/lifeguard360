@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <!-- Page Header -->
    <div class="flex justify-between items-start mb-8">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white mb-2">
                {{ $emergency->getTypeLabel() }}
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-400">
                Emergency ID: #{{ $emergency->id }}
            </p>
        </div>
        <div class="text-right">
            <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold
                @if($emergency->status === 'active')
                    bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-200
                @elseif($emergency->status === 'pending')
                    bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-200
                @else
                    bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200
                @endif
            ">
                {{ $emergency->getStatusLabel() }}
            </span>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Reported: {{ $emergency->reported_at?->format('M d, Y g:i A') ?? 'N/A' }}
            </p>
        </div>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="mb-6 p-4 bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 rounded-lg">
            <p class="text-green-800 dark:text-green-200">{{ session('success') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content (Left) -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Incident Details Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">📋 Incident Details</h2>

                <div class="space-y-6">
                    <!-- Title -->
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-2">Title</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $emergency->title }}</p>
                    </div>

                    <!-- Type & Severity -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-2">Type</p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $emergency->getTypeLabel() }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-2">Severity</p>
                            <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $emergency->getSeverityLabel() }}</p>
                        </div>
                    </div>

                    <!-- Location -->
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-2">Location</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ $emergency->getFormattedLocation() }}</p>
                    </div>

                    <!-- Description -->
                    <div class="border-b border-gray-200 dark:border-gray-700 pb-4">
                        <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-2">Description</p>
                        <p class="text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $emergency->description }}</p>
                    </div>

                    <!-- Metadata -->
                    <div class="grid grid-cols-2 gap-6 pt-4">
                        <div>
                            <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-2">Reported At</p>
                            <p class="text-gray-700 dark:text-gray-300">
                                {{ $emergency->reported_at?->format('M d, Y g:i A') ?? 'N/A' }}
                            </p>
                        </div>
                        @if($emergency->resolved_at)
                            <div>
                                <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 uppercase tracking-wide mb-2">Resolved At</p>
                                <p class="text-gray-700 dark:text-gray-300">
                                    {{ $emergency->resolved_at->format('M d, Y g:i A') }}
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Photo Evidence Section ⭐ NEW -->
            @if ($emergency->hasImages())
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">📸 Photo Evidence</h2>
                    <p class="text-gray-600 dark:text-gray-400 mb-6">{{ $emergency->getImageCount() }} image(s) attached</p>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach ($emergency->getImageUrls() as $imageUrl)
                            <div class="relative group overflow-hidden rounded-lg shadow-md hover:shadow-lg transition">
                                <img src="{{ $imageUrl }}" alt="Emergency evidence" class="w-full h-48 object-cover">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center transition">
                                    <a href="{{ $imageUrl }}" target="_blank" class="bg-white text-gray-900 px-4 py-2 rounded-lg font-semibold hover:bg-gray-100">
                                        View Full
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Map Section (if coordinates available) -->
            @if ($emergency->latitude && $emergency->longitude)
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-8">
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">🗺️ Location Map</h2>

                    <div class="w-full h-96 bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden">
                        <iframe
                            width="100%"
                            height="100%"
                            frameborder="0"
                            style="border:0"
                            src="https://www.google.com/maps/embed/v1/place?key=YOUR_GOOGLE_MAPS_API_KEY&q={{ $emergency->latitude }},{{ $emergency->longitude }}"
                            allowfullscreen=""
                            aria-hidden="false"
                            tabindex="0">
                        </iframe>
                    </div>

                    <p class="mt-4 text-sm text-gray-600 dark:text-gray-400">
                        Coordinates: {{ $emergency->latitude }}, {{ $emergency->longitude }}
                    </p>
                </div>
            @endif
        </div>

        <!-- Sidebar (Right) -->
        <div class="space-y-8">
            <!-- Status Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">⚙️ Status</h3>

                <div class="space-y-4">
                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase mb-1">Current Status</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $emergency->getStatusLabel() }}</p>
                    </div>

                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <p class="text-xs font-semibold text-gray-600 dark:text-gray-400 uppercase mb-1">Response Time</p>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">
                            @if($emergency->getResponseTimeMinutes())
                                {{ $emergency->getResponseTimeMinutes() }} minutes
                            @else
                                Pending
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Assigned Responders Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">👥 Assigned Responders</h3>

                @if ($emergency->responders->isEmpty())
                    <p class="text-gray-600 dark:text-gray-400">No responders assigned yet.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($emergency->responders as $responder)
                            <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-lg border-l-4 border-blue-500">
                                <p class="font-semibold text-gray-900 dark:text-white">{{ $responder->name }}</p>
                                <p class="text-xs text-gray-600 dark:text-gray-400">
                                    {{ $responder->unit }} • {{ $responder->badge_number }}
                                </p>
                                <span class="inline-block mt-2 px-2 py-1 text-xs rounded-full bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-200">
                                    {{ ucfirst($responder->status) }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Actions Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">⚡ Actions</h3>

                <div class="space-y-3">
                    <a href="{{ route('emergencies.edit', $emergency) }}" class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg text-center transition">
                        ✏️ Edit
                    </a>

                    @if ($emergency->status !== 'resolved')
                        <form action="{{ route('emergencies.resolve', $emergency) }}" method="POST" class="w-full">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded-lg transition" onclick="return confirm('Mark as resolved?')">
                                ✅ Resolve
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('emergencies.destroy', $emergency) }}" method="POST" class="w-full">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition" onclick="return confirm('Delete this emergency? This cannot be undone.')">
                            🗑️ Delete
                        </button>
                    </form>

                    <a href="{{ route('emergencies.index') }}" class="block w-full bg-gray-600 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded-lg text-center transition">
                        ← Back
                    </a>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">📊 Statistics</h3>

                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <p class="text-gray-600 dark:text-gray-400">Images</p>
                        <p class="font-bold text-gray-900 dark:text-white">{{ $emergency->getImageCount() }}</p>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-gray-600 dark:text-gray-400">Responders</p>
                        <p class="font-bold text-gray-900 dark:text-white">{{ $emergency->responders->count() }}</p>
                    </div>
                    <div class="flex justify-between items-center">
                        <p class="text-gray-600 dark:text-gray-400">Critical</p>
                        <p class="font-bold
                            @if($emergency->isCritical())
                                text-red-600
                            @else
                                text-green-600
                            @endif
                        ">
                            {{ $emergency->isCritical() ? 'Yes ⛔' : 'No 🟢' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
