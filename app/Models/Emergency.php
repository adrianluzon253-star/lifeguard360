<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Emergency extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'type',
        'severity',
        'status',
        'location',
        'latitude',
        'longitude',
        'description',
        'images',
        'reported_at',
        'resolved_at',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'images' => 'array',
        'reported_at' => 'datetime',
        'resolved_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    /**
     * The attributes that should be visible in arrays.
     */
    protected $visible = [
        'id',
        'title',
        'type',
        'severity',
        'status',
        'location',
        'latitude',
        'longitude',
        'description',
        'images',
        'reported_at',
        'resolved_at',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the responders assigned to this emergency.
     */
    public function responders(): BelongsToMany
    {
        return $this->belongsToMany(Responder::class, 'emergency_responder')
            ->withTimestamps();
    }

    /**
     * Check if emergency has images.
     *
     * @return bool
     */
    public function hasImages(): bool
    {
        return !empty($this->images) && is_array($this->images) && count($this->images) > 0;
    }

    /**
     * Get image URLs from storage.
     *
     * @return array Array of full image URLs
     */
    public function getImageUrls(): array
    {
        if (!$this->hasImages()) {
            return [];
        }

        return array_map(function ($imagePath) {
            return asset('storage/' . $imagePath);
        }, $this->images);
    }

    /**
     * Get image count.
     *
     * @return int
     */
    public function getImageCount(): int
    {
        return $this->hasImages() ? count($this->images) : 0;
    }

    /**
     * Scope to get active emergencies.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to get pending emergencies.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope to get resolved emergencies.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    /**
     * Scope to get critical emergencies.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCritical($query)
    {
        return $query->where('severity', 'critical');
    }

    /**
     * Scope to get high severity emergencies.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeHighSeverity($query)
    {
        return $query->where('severity', 'high');
    }

    /**
     * Scope to filter by emergency type.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param string $type
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Get emergency type label with emoji and description.
     *
     * @return string
     */
    public function getTypeLabel(): string
    {
        $types = [
            'fire' => '🔥 Fire Emergency',
            'flood' => '🌊 Flood Event',
            'crime' => '🚔 Crime in Progress',
            'medical' => '🚑 Medical Emergency',
            'gas_leak' => '⚠️ Gas Leak',
            'hostage' => '🚨 Hostage Situation',
            'accident' => '🚗 Traffic Accident',
            'earthquake' => '🌍 Earthquake Alert',
        ];

        return $types[$this->type] ?? ucfirst($this->type);
    }

    /**
     * Get type emoji only.
     *
     * @return string
     */
    public function getTypeEmoji(): string
    {
        $emojis = [
            'fire' => '🔥',
            'flood' => '🌊',
            'crime' => '🚔',
            'medical' => '🚑',
            'gas_leak' => '⚠️',
            'hostage' => '🚨',
            'accident' => '🚗',
            'earthquake' => '🌍',
        ];

        return $emojis[$this->type] ?? '📍';
    }

    /**
     * Get severity color for UI.
     *
     * @return string
     */
    public function getSeverityColor(): string
    {
        $colors = [
            'critical' => '#c62828',
            'high' => '#f57c00',
            'medium' => '#fbc02d',
            'low' => '#388e3c',
        ];

        return $colors[$this->severity] ?? '#9098b1';
    }

    /**
     * Get severity level label.
     *
     * @return string
     */
    public function getSeverityLabel(): string
    {
        $severity = [
            'low' => '🟢 Low',
            'medium' => '🟡 Medium',
            'high' => '🔴 High',
            'critical' => '⛔ Critical',
        ];

        return $severity[$this->severity] ?? ucfirst($this->severity);
    }

    /**
     * Get status label.
     *
     * @return string
     */
    public function getStatusLabel(): string
    {
        $statuses = [
            'active' => '🔴 Active',
            'pending' => '🟡 Pending',
            'resolved' => '🟢 Resolved',
        ];

        return $statuses[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Mark emergency as resolved.
     *
     * @return bool
     */
    public function markAsResolved(): bool
    {
        $this->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        // Clear responders assignment
        $this->responders()->detach();

        return true;
    }

    /**
     * Assign responders to emergency.
     *
     * @param array $responderIds
     * @return void
     */
    public function assignResponders(array $responderIds): void
    {
        if (!empty($responderIds)) {
            // Attach responders with timestamps
            $this->responders()->sync($responderIds);

            // Update responders status to 'responding'
            Responder::whereIn('id', $responderIds)
                ->update(['status' => 'responding']);

            // Update emergency status to 'active'
            $this->update(['status' => 'active']);
        }
    }

    /**
     * Get response time in minutes.
     *
     * @return int|null
     */
    public function getResponseTimeMinutes(): ?int
    {
        if (!$this->reported_at || !$this->resolved_at) {
            return null;
        }

        return $this->reported_at->diffInMinutes($this->resolved_at);
    }

    /**
     * Check if emergency is critical.
     *
     * @return bool
     */
    public function isCritical(): bool
    {
        return $this->severity === 'critical';
    }

    /**
     * Check if emergency is unresolved.
     *
     * @return bool
     */
    public function isUnresolved(): bool
    {
        return $this->status !== 'resolved';
    }

    /**
     * Get formatted location with coordinates.
     *
     * @return string
     */
    public function getFormattedLocation(): string
    {
        if ($this->latitude && $this->longitude) {
            return "{$this->location} ({$this->latitude}, {$this->longitude})";
        }

        return $this->location;
    }
}
