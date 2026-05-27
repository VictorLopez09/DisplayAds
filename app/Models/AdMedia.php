<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class AdMedia extends Model
{
    protected $table = 'ad_media';

    protected $fillable = [
        'ad_collection_id',
        'type',
        'disk',
        'path',
        'url',
        'title',
        'caption',
        'link_url',
        'duration_seconds',
        'sort_order',
        'starts_at',
        'ends_at',
        'daily_start_time',
        'daily_end_time',
        'weekdays',
        'is_active',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'weekdays' => 'array',
        'is_active' => 'boolean',
    ];

    protected $appends = [
        'src',
    ];

    public function collection(): BelongsTo
    {
        return $this->belongsTo(AdCollection::class, 'ad_collection_id');
    }

    public function getSrcAttribute(): ?string
    {
        if ($this->url) {
            return $this->url;
        }

        if ($this->path) {
            return Storage::disk($this->disk ?: 'public')->url($this->path);
        }

        return null;
    }

    public function isVisibleAt(Carbon $now): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->starts_at && $this->starts_at->greaterThan($now)) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->lessThan($now)) {
            return false;
        }

        if (! $this->isAllowedWeekday($now)) {
            return false;
        }

        if (! $this->isAllowedTime($now)) {
            return false;
        }

        return true;
    }

    private function isAllowedWeekday(Carbon $now): bool
    {
        $weekdays = $this->weekdays;

        if (empty($weekdays)) {
            return true;
        }

        $todayIso = $now->dayOfWeekIso;

        foreach ($weekdays as $weekday) {
            if ($this->normalizeWeekday($weekday) === $todayIso) {
                return true;
            }
        }

        return false;
    }

    private function normalizeWeekday(mixed $weekday): ?int
    {
        if (is_numeric($weekday)) {
            $number = (int) $weekday;

            if ($number === 0) {
                return 7;
            }

            if ($number >= 1 && $number <= 7) {
                return $number;
            }

            return null;
        }

        $value = strtolower(trim((string) $weekday));

        return match ($value) {
            'monday', 'mon', 'lunes', 'lun' => 1,
            'tuesday', 'tue', 'martes', 'mar' => 2,
            'wednesday', 'wed', 'miercoles', 'miércoles', 'mie', 'mié' => 3,
            'thursday', 'thu', 'jueves', 'jue' => 4,
            'friday', 'fri', 'viernes', 'vie' => 5,
            'saturday', 'sat', 'sabado', 'sábado', 'sab', 'sáb' => 6,
            'sunday', 'sun', 'domingo', 'dom' => 7,
            default => null,
        };
    }

    private function isAllowedTime(Carbon $now): bool
    {
        $start = $this->normalizeTime($this->daily_start_time);
        $end = $this->normalizeTime($this->daily_end_time);

        if (! $start && ! $end) {
            return true;
        }

        $current = $now->format('H:i:s');

        if ($start && ! $end) {
            return $current >= $start;
        }

        if (! $start && $end) {
            return $current <= $end;
        }

        if ($start <= $end) {
            return $current >= $start && $current <= $end;
        }

        return $current >= $start || $current <= $end;
    }

    private function normalizeTime(mixed $time): ?string
    {
        if (! $time) {
            return null;
        }

        return Carbon::parse($time)->format('H:i:s');
    }
}