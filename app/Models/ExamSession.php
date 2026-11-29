<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class ExamSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'exam_room_id',
        'delivery_mode',
        'max_participants',
        'allow_self_registration',
        'name',
        'session_code',
        'start_time',
        'end_time',
        'token',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'max_participants' => 'integer',
            'allow_self_registration' => 'boolean',
            'start_time' => 'datetime',
            'end_time' => 'datetime',
        ];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(ExamRoom::class, 'exam_room_id')->withDefault([
            'name' => 'Daring / Jarak Jauh (Online CBT)',
            'location' => 'Virtual Remote',
            'capacity' => 1000,
        ]);
    }

    public function isOnline(): bool
    {
        return empty($this->exam_room_id);
    }

    /**
     * Hitung kuota kapasitas efektif sesi ujian (override sesi atau kapasitas ruang fisik).
     */
    public function effectiveCapacity(): ?int
    {
        if ($this->max_participants !== null && (int) $this->max_participants > 0) {
            return (int) $this->max_participants;
        }

        if (! $this->isOnline() && $this->exam_room_id) {
            return (int) ($this->room?->capacity ?? 30);
        }

        return null;
    }

    public function isFull(?int $currentCount = null): bool
    {
        $capacity = $this->effectiveCapacity();
        if ($capacity === null) {
            return false;
        }

        $count = $currentCount ?? $this->participants()->count();

        return $count >= $capacity;
    }

    public function getDeliveryModeLabel(): string
    {
        return match ($this->delivery_mode) {
            'offline' => 'Luring / Tatap Muka (Lab CBT)',
            'hybrid' => 'Hybrid (Luring & Daring)',
            default => 'Daring / Jarak Jauh (Online CBT)',
        };
    }

    public function proctors(): HasMany
    {
        return $this->hasMany(ExamProctor::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(ExamParticipant::class);
    }

    public function incidents(): HasMany
    {
        return $this->hasMany(ExamIncidentLog::class, 'exam_session_id');
    }

    /**
     * Bangkitkan token rilis ujian baru (6 karakter alfanumerik) (FULL-FEATURE 10.4).
     */
    public function generateToken(): string
    {
        $this->token = strtoupper(Str::random(6));
        $this->save();

        return $this->token;
    }
}
