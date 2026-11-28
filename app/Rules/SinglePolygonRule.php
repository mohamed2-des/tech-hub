<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SinglePolygonRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Handle null or empty values
        if (empty($value)) {
            $fail(__('Please draw a polygon.'));
            return;
        }

        $data = $value;
        
        // Decode JSON string if needed (Filament may pass as string)
        if (is_string($data)) {
            $decoded = json_decode($data, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data = $decoded;
            } else {
                $fail(__('Invalid polygon data format.'));
                return;
            }
        }

        if (!is_array($data)) {
            $fail(__('Please draw a polygon.'));
            return;
        }

        // The MapPicker may wrap the geometry under a 'geojson' key.
        $geo = array_key_exists('geojson', $data) ? $data['geojson'] : $data;
        $type = $geo['type'] ?? null;

        // Handle FeatureCollection format
        if ($type === 'FeatureCollection') {
            $features = $geo['features'] ?? [];
            if (count($features) !== 1) {
                $fail(__('Only one polygon is allowed.'));
                return;
            }
            $geo = $features[0]['geometry'] ?? null;
            $type = is_array($geo) ? ($geo['type'] ?? null) : null;
        }

        // Handle Feature format
        if ($type === 'Feature') {
            $geo = $geo['geometry'] ?? null;
            $type = is_array($geo) ? ($geo['type'] ?? null) : null;
        }

        if (!is_array($geo)) {
            $fail(__('Please draw a polygon.'));
            return;
        }

        // If geometry is a raw ring (array of [lng,lat] or [lat,lng] points), accept as a single polygon.
        if (isset($geo[0]) && is_array($geo[0])) {
            $firstPoint = $geo[0];
            if (isset($firstPoint[0]) && isset($firstPoint[1]) && is_numeric($firstPoint[0]) && is_numeric($firstPoint[1])) {
                if (count($geo) < 3) {
                    $fail(__('A polygon must have at least 3 points.'));
                    return;
                }
                // Valid single ring interpreted as one polygon
                return;
            }
        }

        // Check for MultiPolygon (not allowed)
        if (($geo['type'] ?? null) === 'MultiPolygon') {
            $fail(__('Only one polygon is allowed.'));
            return;
        }

        // Check for Polygon type
        if (($geo['type'] ?? null) !== 'Polygon') {
            $fail(__('Please draw a polygon.'));
            return;
        }

        // Validate Polygon coordinates structure
        $coordinates = $geo['coordinates'] ?? null;
        if (!is_array($coordinates) || empty($coordinates)) {
            $fail(__('Invalid polygon coordinates.'));
            return;
        }

        // Polygon coordinates should be an array of rings (first ring is outer boundary)
        $outerRing = $coordinates[0] ?? null;
        if (!is_array($outerRing) || count($outerRing) < 3) {
            $fail(__('A polygon must have at least 3 points.'));
            return;
        }
    }
}

