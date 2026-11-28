<?php

namespace App\Core\Helpers;

use BackedEnum;

class ApiLabeledValue
{
    /**
     * Standard API shape for enums / labeled values: { id, name }.
     * Task statuses also include bg_color and f_color when the enum exposes them.
     *
     * - id: enum backed value
     * - name: translated display text for the current locale
     *
     * @return array{id: int|string, name: string, bg_color?: string, f_color?: string}
     */
    public static function make(int|string $id, string $name, ?string $bgColor = null, ?string $fontColor = null): array
    {
        $value = [
            'id' => $id,
            'name' => $name,
        ];

        if ($bgColor !== null) {
            $value['bg_color'] = $bgColor;
        }

        if ($fontColor !== null) {
            $value['f_color'] = $fontColor;
        }

        return $value;
    }

    /**
     * @return array{id: int|string, name: string, bg_color?: string, f_color?: string}
     */
    public static function fromEnum(BackedEnum $enum, ?string $name = null): array
    {
        $fallbackName = $name
            ?? (method_exists($enum, 'toString') ? $enum->toString() : null)
            ?? strtolower($enum->name);

        $translatedName = method_exists($enum, 'label')
            ? $enum->label()
            : $fallbackName;

        $bgColor = method_exists($enum, 'bgColor') ? $enum->bgColor() : null;
        $fontColor = method_exists($enum, 'fontColor') ? $enum->fontColor() : null;

        return self::make($enum->value, $translatedName, $bgColor, $fontColor);
    }
}
