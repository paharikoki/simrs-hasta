<?php
/**
 * Tema warna APM.
 * Ubah nilai pada array ini untuk menyesuaikan APM dengan identitas rumah sakit.
 */
$apmTheme = [
    'primary' => '#17a2b8',
    'primary_dark' => '#117a8b',
    'navy' => '#17324d',
    'background' => '#eef7f9',
    'background_start' => '#e9f7fa',
    'background_middle' => '#f8fbfc',
    'background_end' => '#dff1f5',
    'muted' => '#637381',
    'surface' => '#ffffff',
    'surface_alt' => '#f7fbfc',
    'border' => '#d4e8ec',
    'primary_soft' => '#e8f8fa',
    'primary_pale' => '#edf9fb',
    'primary_border' => '#c9e0e5',
];

$hexToRgb = static function (string $hex): string {
    $hex = ltrim($hex, '#');
    if (strlen($hex) === 3) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    if (!preg_match('/^[0-9a-f]{6}$/i', $hex)) {
        return '23, 162, 184';
    }
    return hexdec(substr($hex, 0, 2)) . ', '
        . hexdec(substr($hex, 2, 2)) . ', '
        . hexdec(substr($hex, 4, 2));
};
?>
<style id="apm-theme">
    :root {
        --primary: <?= esc($apmTheme['primary']) ?>;
        --primary-dark: <?= esc($apmTheme['primary_dark']) ?>;
        --primary-rgb: <?= esc($hexToRgb($apmTheme['primary'])) ?>;
        --navy: <?= esc($apmTheme['navy']) ?>;
        --navy-rgb: <?= esc($hexToRgb($apmTheme['navy'])) ?>;
        --bg: <?= esc($apmTheme['background']) ?>;
        --bg-start: <?= esc($apmTheme['background_start']) ?>;
        --bg-middle: <?= esc($apmTheme['background_middle']) ?>;
        --bg-end: <?= esc($apmTheme['background_end']) ?>;
        --muted: <?= esc($apmTheme['muted']) ?>;
        --surface: <?= esc($apmTheme['surface']) ?>;
        --surface-alt: <?= esc($apmTheme['surface_alt']) ?>;
        --theme-border: <?= esc($apmTheme['border']) ?>;
        --primary-soft: <?= esc($apmTheme['primary_soft']) ?>;
        --primary-pale: <?= esc($apmTheme['primary_pale']) ?>;
        --primary-border: <?= esc($apmTheme['primary_border']) ?>;
    }
</style>
