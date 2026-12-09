<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seminar extends Model
{
    protected $fillable = [
        'category_id', 'admin_id', 'title', 'slug', 'description', 'speaker',
        'seminar_date', 'start_time', 'end_time', 'location', 'quota',
        'poster', 'registration_deadline', 'status',
    ];

    protected $casts = [
        'seminar_date' => 'date',
        'registration_deadline' => 'date',
        'quota' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Jumlah pendaftar yang masih memakai kuota (pending + accepted). */
    public function getUsedQuotaAttribute(): int
    {
        return $this->registrations()->whereIn('status', ['pending', 'accepted'])->count();
    }

    public function getRemainingQuotaAttribute(): int
    {
        return max(0, $this->quota - $this->used_quota);
    }

    public function getPosterUrlAttribute(): ?string
    {
        return $this->poster ? asset('storage/' . $this->poster) : null;
    }

    public function getTimeRangeAttribute(): string
    {
        return substr($this->start_time, 0, 5) . ' - ' . substr($this->end_time, 0, 5) . ' WIB';
    }

    public function isRegistrationOpen(): bool
    {
        return $this->status === 'open'
            && $this->registration_deadline->copy()->endOfDay()->isFuture();
    }

    public function isFull(): bool
    {
        return $this->remaining_quota <= 0;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'draft' => 'Draft',
            'open' => 'Pendaftaran Dibuka',
            'closed' => 'Pendaftaran Ditutup',
            'finished' => 'Selesai',
            default => $this->status,
        };
    }
}
