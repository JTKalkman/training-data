<?php

namespace App\Models;

use App\Support\Services\PaceZoneGenerator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class PaceZoneSet extends Model
{
    protected $fillable = [
        'user_id', 
        'mas_seconds_per_km', 
        'source',
        'scheme'
    ];

    public function paceZones(): HasMany
    {
        return $this->hasMany(PaceZone::class);
    }

    public function trainingSessions(): HasMany
    {
        return $this->hasMany(TrainingSession::class);
    }

    public function activeForPhysicalData(): HasMany
    {
        return $this->hasMany(PhysicalData::class, 'active_pace_zone_set_id');
    }

    public static function forMas(PhysicalData $physicalData): PaceZoneSet
    {
        return DB::transaction(function () use ($physicalData) {
            $set = self::firstOrCreate([
                'user_id' => $physicalData->user_id,
                'source' => 'default',
                'scheme' => 'polar_mas_5',
                'mas_seconds_per_km' => $physicalData->mas_seconds_per_km,
            ]);

            /**
             * A new default pace zone set was created because there wasn't any.
             * Generate new default pace zones and make this the active pace zone set
             * in the latest physical data from the user.
             */
            if ($set->wasRecentlyCreated) {
                $zones = (new PaceZoneGenerator())->default(
                    config('pace_zones.polar_mas_5'),
                    $physicalData->mas_seconds_per_km
                );
    
                foreach ($zones as $zone) {
                    $set->paceZones()->create($zone);
                }

                $physicalData->update([
                    'active_pace_zone_set_id' => $set->id
                ]);
            }

            return $set;
        });
    }
}
