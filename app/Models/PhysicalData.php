<?php

namespace App\Models;

use App\Observers\PhysicalDataObserver;
use App\Support\Calculators\PaceCalculator;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

#[ObservedBy([PhysicalDataObserver::class])]
class PhysicalData extends Model
{
    /**
     * active_pace_zone_set_id should stay out of fillable, so a
     * form can never set the pointer. Only the observer and the
     * zones page set it.
     */
    protected $fillable = [
        'weight_kg',
        'height_cm',
        'resting_heart_rate',
        'max_heart_rate',
        'aerobic_threshold_bpm',
        'anaerobic_threshold_bpm',
        'mas_seconds_per_km',
        'vo2_max',
        'map_watts',
        'ftp_watts',
    ];

    protected $appends = ['mas_pace'];

    protected $casts = [
        'weight_kg' => 'float',
        'height_cm' => 'integer',
        'resting_heart_rate' => 'integer',
        'max_heart_rate' => 'integer',
        'aerobic_threshold_bpm' => 'integer',
        'anaerobic_threshold_bpm' => 'integer',
        'mas_seconds_per_km' => 'integer',
        'vo2_max' => 'float',
        'map_watts' => 'integer',
        'ftp_watts' => 'integer',
    ];

    private const TRACKED = [
        'weight_kg' => 1, 'vo2_max' => 1,          // decimals to compare at
        'height_cm' => 0, 'resting_heart_rate' => 0, 'max_heart_rate' => 0,
        'aerobic_threshold_bpm' => 0, 'anaerobic_threshold_bpm' => 0,
        'mas_seconds_per_km' => 0, 'map_watts' => 0, 'ftp_watts' => 0,
    ];

    private function normalize(mixed $value, int $scale): int|float|null
    {
        return $value === null ? null : round((float) $value, $scale);
    }

    protected function masPace(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->mas_seconds_per_km !== null
                ? PaceCalculator::fromSeconds($this->mas_seconds_per_km)
                : null,
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activePaceZoneSet(): BelongsTo
    {
        return $this->belongsTo(PaceZoneSet::class, 'active_pace_zone_set_id');
    }

    public function record(User $user, array $data): PhysicalData
    {
        $incoming = Arr::only($data, array_keys(self::TRACKED)); // Null stays, absent keys drop out
        $current = $user->physicalData()->latest('id')->first();

        if ($current === null) {
            return $user->physicalData()->create($incoming);
        }

        $changed = false;
        foreach ($incoming as $key => $value) {
            $scale = self::TRACKED[$key];
            if ($this->normalize($value, $scale) !== $this->normalize($current->{$key}, $scale)) {
                $changed = true;
                break;
            }
        }

        if (! $changed) {
            return $current;
        }

        $new = $current->replicate();
        $new->fill($incoming);
        $new->save();

        return $new;
    }
}
