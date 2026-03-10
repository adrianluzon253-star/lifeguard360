<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Responder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'badge_number',
        'unit',
        'role',
        'phone',
        'email',
        'password',
        'status',
        'location',
        'assigned_emergency_id',
        'latitude',
        'longitude',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    /**
     * Emergencies assigned via pivot table.
     */
    public function emergencies(): BelongsToMany
    {
        return $this->belongsToMany(Emergency::class, 'emergency_responder')
            ->withTimestamps();
    }

    /**
     * Currently assigned emergency (direct foreign key).
     */
    public function assignedEmergency(): BelongsTo
    {
        return $this->belongsTo(Emergency::class, 'assigned_emergency_id');
    }

    /**
     * Alias used by some blade views.
     */
    public function currentEmergency(): BelongsTo
    {
        return $this->belongsTo(Emergency::class, 'assigned_emergency_id');
    }

    // ── Scopes ─────────────────────────────────────────────────────────────

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeResponding($query)
    {
        return $query->where('status', 'responding');
    }

    public function scopeOnDuty($query)
    {
        return $query->where('status', 'on_duty');
    }

    public function scopeByUnit($query, string $unit)
    {
        return $query->where('unit', $unit);
    }

    // ── Accessors (used by blade views) ───────────────────────────────────

    /**
     * Unit emoji icon — used in responders.index blade.
     */
    public function getUnitIconAttribute(): string
    {
        return [
            'Police'  => '👮',
            'Fire'    => '🚒',
            'Medical' => '🚑',
            'Rescue'  => '🛟',
        ][$this->unit] ?? '👤';
    }

    /**
     * Status dot color — used in responders.index blade.
     */
    public function getStatusDotAttribute(): string
    {
        return [
            'available'  => '#27ae60',
            'responding' => '#f57c00',
            'on_duty'    => '#1976d2',
            'off_duty'   => '#9098b1',
        ][$this->status] ?? '#9098b1';
    }

    /**
     * Human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return [
            'available'  => 'Available',
            'responding' => 'Responding',
            'on_duty'    => 'On Duty',
            'off_duty'   => 'Off Duty',
        ][$this->status] ?? ucfirst($this->status);
    }

    /**
     * Full status label with emoji.
     */
    public function getStatusLabel(): string
    {
        return [
            'available'  => '🟢 Available',
            'responding' => '🔴 Responding',
            'on_duty'    => '🟡 On Duty',
            'off_duty'   => '⚫ Off Duty',
        ][$this->status] ?? ucfirst($this->status);
    }

    /**
     * Unit label with emoji.
     */
    public function getUnitLabel(): string
    {
        return [
            'Police'  => '🚔 Police',
            'Fire'    => '🚒 Fire',
            'Medical' => '🏥 Medical',
            'Rescue'  => '🚁 Rescue',
        ][$this->unit] ?? $this->unit;
    }

    // ── Helper methods ─────────────────────────────────────────────────────

    public function updateStatus(string $newStatus): bool
    {
        return $this->update(['status' => $newStatus]);
    }

    public function respondToEmergency(Emergency $emergency): bool
    {
        return $this->update([
            'status'                => 'responding',
            'assigned_emergency_id' => $emergency->id,
        ]);
    }

    public function makeAvailable(): bool
    {
        return $this->update([
            'status'                => 'available',
            'assigned_emergency_id' => null,
        ]);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    public function isResponding(): bool
    {
        return $this->status === 'responding';
    }
}
