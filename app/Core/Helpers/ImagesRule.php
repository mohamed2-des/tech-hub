<?php

namespace App\Core\Helpers;


class ImagesRule
{

    public static $rules = [
        'profile' => [
            'default_image' => 'profile.jpg',
            'is_required' => false,
            'max_size' => 5120,
            'extensions' => ['jpg', 'jpeg', 'png', 'gif']
        ],

        'chat_file' => [
            'default_image' => 'chat_file.jpg',
            'is_required' => false,
            'max_size' => 20480,
            'extensions' => ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx', 'mp4', 'mov']
        ],
   ];
    public static function getRules(string $type): array
    {
        return self::$rules[$type] ?? [];
    }

    public static function getMimes(string $type): array
    {
        return self::$rules[$type]['mimes'] ?? [];
    }

    public static function getMaxSize(string $type): int
    {
        return self::$rules[$type]['max_size'] ?? 0;
    }

    public static function getLineValidationRule(string $type): string
    {
        $rules = [];
        $typeRules = self::getRules($type);

        if (isset($typeRules['is_required']) && $typeRules['is_required']) {
            $rules[] = 'required';
        } else {
            $rules[] = 'nullable';
        }
        if (isset($typeRules['extensions']) && is_array($typeRules['extensions'])) {
            $rules[] = 'mimes:' . implode(',', $typeRules['extensions']);
        }
        if (isset($typeRules['max_size']) && is_int($typeRules['max_size']) && $typeRules['max_size'] > 0) {
            $rules[] = 'max:' . $typeRules['max_size'];
        }
        return implode('|', $rules);
    }
}
