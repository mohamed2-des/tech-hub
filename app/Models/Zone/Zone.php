<?php

namespace App\Models\Zone;


use App\Enums\User\RoleEnum;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'points',
        'is_active',
        'min_lat',
        'max_lat',
        'min_lng',
        'max_lng',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        // Add hidden fields here
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
       return [
        'points' => 'json',
        'min_lat' => 'float',
        'max_lat' => 'float',
        'min_lng' => 'float',
        'max_lng' => 'float',
       ];
    }

    /**
     * Boot method to auto-calculate bounding box on save
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($zone) {
            if ($zone->isDirty('points')) {
                $zone->calculateAndSetBoundingBox();
            }
        });
    }

    /**
     * Get coordinates attribute - extracts polygon coordinates array
     * Returns format: [['lat' => ..., 'lng' => ...], ...]
     */
    public function getCoordinatesAttribute(): array
    {
        return $this->getPolygonCoordinates();
    }

    /**
     * Extract polygon coordinates from stored GeoJSON for use with pointInPolygon()
     * Returns format: [['lat' => ..., 'lng' => ...], ...]
     */
    public function getPolygonCoordinates(): array
    {
        $points = $this->points;

        if (empty($points) || !is_array($points)) {
            return [];
        }

        $geo = $points;

        // Handle if geojson is nested under 'geojson' key
        if (is_array($geo) && array_key_exists('geojson', $geo)) {
            $geo = $geo['geojson'];
        }

        // Handle FeatureCollection
        if (($geo['type'] ?? null) === 'FeatureCollection') {
            $features = $geo['features'] ?? [];
            if (empty($features) || !isset($features[0])) {
                return [];
            }
            $geo = $features[0]['geometry'] ?? null;
        }

        // Handle Feature
        if (($geo['type'] ?? null) === 'Feature') {
            $geo = $geo['geometry'] ?? null;
        }

        // Extract coordinates from Polygon
        if (($geo['type'] ?? null) === 'Polygon' && isset($geo['coordinates'][0])) {
            $coordinates = $geo['coordinates'][0]; // First ring is outer boundary
            if (empty($coordinates)) {
                return [];
            }

            $polygon = [];
            foreach ($coordinates as $coord) {
                if (isset($coord[0]) && isset($coord[1]) && is_numeric($coord[0]) && is_numeric($coord[1])) {
                    $polygon[] = [
                        'lat' => $coord[1], // GeoJSON is [lng, lat], convert to [lat, lng]
                        'lng' => $coord[0]
                    ];
                }
            }
            return $polygon;
        }

        return [];
    }


    public function clients()
    {
        return $this->hasMany(User::class, 'zone_id')
            ->where('is_active', 1)
            ->where('type', RoleEnum::CLIENT->value);
    }



    /**
     * Calculate bounding box from polygon coordinates
     * Returns ['min_lat' => ..., 'max_lat' => ..., 'min_lng' => ..., 'max_lng' => ...]
     */
    public function calculateBoundingBox(): array
    {
        $coordinates = $this->getPolygonCoordinates();

        if (empty($coordinates)) {
            return [
                'min_lat' => null,
                'max_lat' => null,
                'min_lng' => null,
                'max_lng' => null,
            ];
        }

        $lats = array_column($coordinates, 'lat');
        $lngs = array_column($coordinates, 'lng');

        return [
            'min_lat' => min($lats),
            'max_lat' => max($lats),
            'min_lng' => min($lngs),
            'max_lng' => max($lngs),
        ];
    }

    /**
     * Calculate and set bounding box attributes
     */
    public function calculateAndSetBoundingBox(): void
    {
        $bbox = $this->calculateBoundingBox();
        $this->min_lat = $bbox['min_lat'];
        $this->max_lat = $bbox['max_lat'];
        $this->min_lng = $bbox['min_lng'];
        $this->max_lng = $bbox['max_lng'];
    }

    /**
     * Get bounding box as array
     */
    public function getBoundingBoxAttribute(): array
    {
        return [
            'min_lat' => $this->min_lat,
            'max_lat' => $this->max_lat,
            'min_lng' => $this->min_lng,
            'max_lng' => $this->max_lng,
        ];
    }

    /**
     * Check if a point is within the bounding box (fast pre-filter)
     */
    public function pointInBoundingBox(float $lat, float $lng): bool
    {
        if (is_null($this->min_lat) || is_null($this->max_lat) ||
            is_null($this->min_lng) || is_null($this->max_lng)) {
            return false;
        }

        return $lat >= $this->min_lat && $lat <= $this->max_lat &&
               $lng >= $this->min_lng && $lng <= $this->max_lng;
    }

    /**
     * Check if a point is within this zone (bounding box + polygon check)
     */
    public function containsPoint(float $lat, float $lng): bool
    {
        // Fast bounding box check first
        if (!$this->pointInBoundingBox($lat, $lng)) {
            return false;
        }

        // Then precise polygon check
        return isPointInZone($lat, $lng, $this);
    }

    /**
     * Get users (technicians) in this zone
     */
    public function users()
    {
        return $this->hasMany(User::class, 'zone_id');
    }

}
