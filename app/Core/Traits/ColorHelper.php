<?php

namespace App\Core\Traits;

class ColorHelper
{
    public static function toHex(string $color): string
    {
        $color = trim($color);

        // ✅ لو HEX بالفعل (#fff أو #ffffff)
        if (preg_match('/^#([a-fA-F0-9]{3}){1,2}$/', $color)) {
            // حوّل 3-digit HEX إلى 6-digit
            if (strlen($color) === 4) {
                $r = str_repeat(substr($color, 1, 1), 2);
                $g = str_repeat(substr($color, 2, 1), 2);
                $b = str_repeat(substr($color, 3, 1), 2);
                return "#" . $r . $g . $b;
            }
            return strtolower($color);
        }

        // ✅ لو RGB (rgb(255, 0, 0))
        if (stripos($color, 'rgb') === 0) {
            preg_match_all('/\d+/', $color, $matches);
            [$r, $g, $b] = $matches[0];
            return sprintf("#%02x%02x%02x", $r, $g, $b);
        }

        // ✅ لو HSL (hsl(200, 80%, 50%))
        if (stripos($color, 'hsl') === 0) {
            preg_match_all('/[\d.]+/', $color, $matches);
            [$h, $s, $l] = $matches[0];
            return self::hslToHex($h, $s, $l);
        }

        throw new \InvalidArgumentException("Invalid color format: $color");
    }

    private static function hslToHex($h, $s, $l): string
    {
        $h = (float) $h;
        $s = (float) $s / 100;
        $l = (float) $l / 100;

        $c = (1 - abs(2 * $l - 1)) * $s;
        $x = $c * (1 - abs(fmod($h / 60, 2) - 1));
        $m = $l - $c / 2;

        $r = $g = $b = 0;

        if ($h < 60) {
            $r = $c;
            $g = $x;
        } elseif ($h < 120) {
            $r = $x;
            $g = $c;
        } elseif ($h < 180) {
            $g = $c;
            $b = $x;
        } elseif ($h < 240) {
            $r = $x;
            $b = $c;
        } elseif ($h < 300) {
            $r = $c;
            $b = $x;
        } else {
            $r = $x;
            $b = $c;
        }

        $r = (int) (($r + $m) * 255);
        $g = (int) (($g + $m) * 255);
        $b = (int) (($b + $m) * 255);

        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }
}
