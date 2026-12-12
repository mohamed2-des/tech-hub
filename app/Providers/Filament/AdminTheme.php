<?php

namespace App\Providers\Filament;

/**
 * Colours of the admin panel: the website's Concept A palette (off-white, slate, the logo's blue).
 *
 * Filament builds every surface and text colour from these scales. The light mode uses the
 * low steps as surfaces (gray 50 = the off-white page) and the dark mode the high ones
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
            'gray' => self::scale('#f7f8fb', '#eef1f7', '#e3e7f0', '#cfd5e2', '#8b93a7', '#6b7390', '#4a5270', '#363d55', '#2a2f38', '#1a1d23', '#121418'),
            'primary' => self::scale('#eef5ff', '#d9e8ff', '#b5d3ff', '#8cc4ff', '#5aa9ff', '#3b8bf5', '#1e6fe8', '#1858ba', '#164a96', '#153e78', '#0e2549'),
            'success' => self::scale('#e3f5ef', '#c3eadc', '#8fd6bd', '#5bbf9c', '#2fa37e', '#148a68', '#0b6b52', '#0a5643', '#0a4436', '#08352b', '#04201a'),
            'danger' => self::scale('#fdecee', '#fad4d8', '#f4a9b1', '#ec7d89', '#e25464', '#d63b4c', '#c42f3e', '#a3242f', '#821d27', '#64171f', '#3d0d12'),
            'warning' => self::scale('#fdf3e3', '#fae3bd', '#f4c983', '#ecac4a', '#dd9020', '#b8740f', '#955c0a', '#764809', '#5b3809', '#432a08', '#281803'),
            'info' => self::scale('#e1f7f4', '#bcede6', '#86dccf', '#4fd1c1', '#25b5a4', '#12968a', '#0b7a6e', '#0a6158', '#0a4c46', '#093b37', '#052320'),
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
