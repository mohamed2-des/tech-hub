<?php

use App\Settings\ContentSettings;
use App\Settings\GeneralSettings;
use App\Settings\MediaSettings;

if (!function_exists('getModelUrl')) {
    function getModelUrl($model)
    {
        return $model->media->first() ? $model->media->first()->getUrl() : null;
    }
}




if (!function_exists('getLogicLang')) {
    function getLogicLang($key, $replace = []): string
    {
        return __('logic.' . $key, $replace);
    }
}

if (!function_exists('getVdLang')) {
    function getVdLang($key): string
    {
        return __('errors.' . $key);
    }
}

if (!function_exists('getDefaultImage')) {
    function getDefaultImage($imageName): string
    {
        return asset('default/'. $imageName);
    }
}

if (!function_exists('responseSuccess')) {
    function responseSuccess($data = [], $message = 'Success', $statusCode = 200, $pagination = null)
    {
        return response()->json([
            'status' => true,
            'message' => $message,
            'data' => $data,
            'pagination' => $pagination,
        ], $statusCode);
    }
}

if (!function_exists('responseError')) {
    function responseError($message = 'Error', $statusCode = 500)
    {
        return response()->json([
            'status' => false,
            'message' => $message,
            'data' => (object) [],
        ], $statusCode);
    }
}

if (!function_exists('responsePagination')) {
    function responsePagination($model): array
    {
        return [
            'current_page' => $model->currentPage(),
            'last_page' => $model->lastPage(),
            'total' => $model->total(),
            'per_page' => $model->perPage(),
        ];
    }
}


if (!function_exists('pointInPolygon')) {
    function pointInPolygon(array $point, array $polygon): bool
    {
        $x = $point['lat'];
        $y = $point['lng'];
        $inside = false;

        $n = count($polygon);
        for ($i = 0, $j = $n - 1; $i < $n; $j = $i++) {
            $xi = $polygon[$i]['lat'];
            $yi = $polygon[$i]['lng'];
            $xj = $polygon[$j]['lat'];
            $yj = $polygon[$j]['lng'];

            $intersect = (($yi > $y) != ($yj > $y))
                && ($x < ($xj - $xi) * ($y - $yi) / ($yj - $yi) + $xi);

            if ($intersect) {
                $inside = !$inside;
            }
        }
        return $inside;
    }
}


if (!function_exists('isPointInZone')) {
    /**
     * Check if a point (lat, lng) is inside a zone's polygon
     *
     * @param float $lat Latitude of the point
     * @param float $lng Longitude of the point
     * @param \App\Models\Zone\Zone $zone The zone to check against
     * @return bool True if point is inside the zone, false otherwise
     */
    function isPointInZone(float $lat, float $lng, $zone): bool
    {
        $polygon = $zone->coordinates;

        if (empty($polygon)) {
            return false;
        }

        $point = ['lat' => $lat, 'lng' => $lng];
        return pointInPolygon($point, $polygon);
    }
}

if(!function_exists('settings')){
    function settings()
    {
        return [
            app(ContentSettings::class),
            app(MediaSettings::class),
            app(GeneralSettings::class),
        ];
    }
}

if(!function_exists('setting')){
    function setting($group, $name)
    {
            switch ($group) {
                case 'content':
                        $settings = app(ContentSettings::class);
                    break;
                case 'media':
                        $settings = app(MediaSettings::class);
                    break;
                case 'general':
                        $settings = app(GeneralSettings::class);
                    break;
                default:
                    return null;
            }

        return $settings->{$name} ?? null;
    }
}

