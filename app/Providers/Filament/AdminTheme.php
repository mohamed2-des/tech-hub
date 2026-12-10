<?php

namespace App\Providers\Filament;

/**
 * Colours of the admin panel: the website's cream, brown and burnt orange.
 *
 * Filament builds every surface and text colour from these scales. The light mode uses the
 * low steps as surfaces (gray 50 = the cream ground) and the dark mode the high ones
 * (gray 950 = the ground, 900 = cards). `resources/css/filament/admin-theme.css` covers what
 * the scales alone cannot express.
 */
final class AdminTheme
{
    /**
     * @return array<string, array<int, string>>
     */
    public static function colors(): array
    {
        return [
            'gray' => self::scale('#f6efe2', '#efe5d3', '#e6dac4', '#d3c2a5', '#8f7a65', '#7a6453', '#6b5646', '#533a2a', '#3b2519', '#2a1911', '#1a100b'),
            'primary' => self::scale('#fbeee3', '#f6dcc8', '#edbd9b', '#e8a377', '#e0834f', '#c25c26', '#a94a1b', '#853711', '#6a2c0e', '#4f220d', '#311406'),
            'success' => self::scale('#f1f2df', '#e7e9cf', '#d0d5a8', '#b9c186', '#a3ae68', '#76843f', '#56622f', '#434f22', '#353e1c', '#282f16', '#171b0b'),
            'danger' => self::scale('#f9e9e6', '#f2d0cb', '#e5a9a2', '#e8a098', '#dd7d73', '#b5443d', '#8f2c28', '#6f1f1c', '#571816', '#421311', '#280a09'),
            'warning' => self::scale('#faf1dc', '#f4e1b8', '#e8c985', '#dfb65e', '#d0a03c', '#a67618', '#7d5010', '#633e0d', '#4c300c', '#38240b', '#211505'),
            'info' => self::scale('#e8f0ec', '#d0e1dc', '#a6c6c0', '#8ab5af', '#6fa59f', '#3f7c77', '#2b6360', '#214d4b', '#1a3c3a', '#142d2c', '#0b1b1a'),
        ];
    }

    /**
     * @return array<int, string>
     */
    private static function scale(string ...$steps): array
    {
        return array_combine([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950], $steps);
    }
}
