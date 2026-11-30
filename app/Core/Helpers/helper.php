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

