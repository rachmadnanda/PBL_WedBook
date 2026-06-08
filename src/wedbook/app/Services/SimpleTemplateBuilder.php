<?php

namespace App\Services;

use App\Models\Event;

class SimpleTemplateBuilder
{
    public static function eventDisplay(?Event $event = null): array
    {
        $title = trim((string) ($event?->title ?? 'Acara'));
        $groom = trim((string) ($event?->groom_name ?? ''));
        $bride = trim((string) ($event?->bride_name ?? ''));
        $hasCouple = $groom !== '' || $bride !== '';

        if ($hasCouple) {
            $lines = array_values(array_filter([$groom, $groom && $bride ? '&' : null, $bride]));

            return [
                'eyebrow' => 'Wedding Invitation',
                'page_title' => trim(implode(' & ', array_filter([$groom, $bride]))) ?: $title,
                'title_lines' => $lines,
                'subtitle' => $title,
                'is_couple' => true,
            ];
        }

        return [
            'eyebrow' => self::invitationLabel($title),
            'page_title' => $title,
            'title_lines' => self::titleLines($title),
            'subtitle' => 'You are invited',
            'is_couple' => false,
        ];
    }

    public static function getPresets(): array
    {
        return [
            'templates' => self::getTemplates(),
            'fonts' => self::getFonts(),
            'colors' => self::getColors(),
        ];
    }

    public static function generateTemplate(array $config, ?Event $event = null): string
    {
        $templates = self::getTemplates();
        $fonts = self::getFonts();
        $colors = self::getColors();

        $presetKey = $config['design_preset'] ?? 'midnight_elegant';
        $preset = $templates[$presetKey] ?? $templates['midnight_elegant'];
        $fontKey = $config['font'] ?? $preset['font'];
        $font = $fonts[$fontKey] ?? $fonts['serif'];

        $accent = self::cleanColor($config['accent_color'] ?? $preset['accent']);
        $textColor = self::cleanColor($config['text_color'] ?? $preset['text']);
        $nameX = self::percentage($config['guest_name_position_x'] ?? 50);
        $nameY = self::percentage($config['guest_name_position_y'] ?? 62);
        $qrX = self::percentage($config['qr_position_x'] ?? 50);
        $qrY = self::percentage($config['qr_position_y'] ?? 82);
        $includeQr = filter_var($config['include_qr'] ?? true, FILTER_VALIDATE_BOOLEAN);

        $display = self::eventDisplay($event);
        $title = e($display['page_title']);
        $eyebrow = e($display['eyebrow']);
        $subtitle = e($display['subtitle']);
        $mainTitle = self::mainTitleHtml($display['title_lines'], $accent);
        $date = $event?->event_date ? e($event->event_date->format('d F Y')) : 'Tanggal acara';
        $time = $event?->event_time ? e($event->event_time->format('H:i')) . ' WIB' : 'Waktu acara';
        $venue = e($event?->venue_name ?? 'Lokasi acara');

        $qrHtml = $includeQr ? self::qrBlock($qrX, $qrY, $accent) : '';
        $fontImport = $font['import'] ?? '';

        return <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{$title}</title>
    <style>
        {$fontImport}
        * { box-sizing: border-box; }
        body { margin: 0; background: #f5f1eb; font-family: {$font['family']}; }
        .invite-canvas {
            position: relative;
            width: min(100%, 430px);
            min-height: 760px;
            margin: 0 auto;
            overflow: hidden;
            color: {$textColor};
            {$preset['background']}
        }
        .invite-canvas:before {
            content: "";
            position: absolute;
            inset: 18px;
            border: 1px solid {$accent};
            opacity: .55;
            pointer-events: none;
        }
        .invite-content {
            position: relative;
            z-index: 1;
            min-height: 760px;
            padding: 64px 38px 42px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .eyebrow {
            font-family: Arial, sans-serif;
            font-size: 11px;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: {$accent};
            margin-bottom: 36px;
            font-weight: 700;
        }
        .main-title {
            font-size: 48px;
            line-height: 1.08;
            color: {$preset['heading']};
            margin: 0;
            font-weight: 700;
            max-width: 330px;
            overflow-wrap: anywhere;
        }
        .main-title .line { display: block; }
        .main-title .amp { display: block; color: {$accent}; font-size: 34px; margin: 12px 0; }
        .subtitle {
            margin-top: 18px;
            font-family: Arial, sans-serif;
            font-size: 11px;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: {$accent};
            font-weight: 700;
        }
        .details {
            margin-top: 38px;
            font-family: Arial, sans-serif;
            font-size: 13px;
            line-height: 1.8;
            max-width: 280px;
        }
        .guest-name {
            position: absolute;
            left: {$nameX}%;
            top: {$nameY}%;
            transform: translate(-50%, -50%);
            width: 82%;
            z-index: 3;
            text-align: center;
            color: {$preset['heading']};
            text-shadow: 0 2px 14px rgba(255, 255, 255, .85);
        }
        .guest-name span {
            display: block;
            font-family: Arial, sans-serif;
            font-size: 10px;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-bottom: 6px;
            color: {$accent};
        }
        .guest-name strong {
            font-size: 28px;
            line-height: 1.2;
        }
        .qr-slot {
            position: absolute;
            left: {$qrX}%;
            top: {$qrY}%;
            transform: translate(-50%, -50%);
            z-index: 4;
            background: rgba(255, 255, 255, .92);
            padding: 10px;
            border-radius: 10px;
            border: 1px solid rgba(0, 0, 0, .08);
            box-shadow: 0 10px 25px rgba(0, 0, 0, .12);
        }
        .qr-slot svg, .qr-slot img { display: block; width: 96px; height: 96px; }
    </style>
</head>
<body>
    <div class="invite-canvas">
        <div class="invite-content">
            <div class="eyebrow">{$eyebrow}</div>
            <h1 class="main-title">{$mainTitle}</h1>
            <div class="subtitle">{$subtitle}</div>
            <div class="details">
                <strong>{$date}</strong><br>
                {$time}<br>
                {$venue}
            </div>
        </div>
        <div class="guest-name"><span>Kepada Yth.</span><strong>[[GUEST_NAME]]</strong></div>
        {$qrHtml}
    </div>
</body>
</html>
HTML;
    }

    public static function generateCss($config): string
    {
        return '/* Template generated by SimpleTemplateBuilder */';
    }

    private static function getTemplates(): array
    {
        return [
            'midnight_elegant' => [
                'name' => 'Midnight Elegant',
                'font' => 'serif',
                'accent' => '#e8d6b0',
                'text' => '#f8f4ea',
                'heading' => '#ffffff',
                'background' => 'background: radial-gradient(circle at top, #26343d 0%, #050607 68%, #000000 100%);',
            ],
            'classic_gold' => [
                'name' => 'Classic Gold',
                'font' => 'serif',
                'accent' => '#b4874b',
                'text' => '#34251b',
                'heading' => '#4b3325',
                'background' => 'background: linear-gradient(180deg, #fffaf1 0%, #f3e5d2 100%);',
            ],
            'sage_minimal' => [
                'name' => 'Sage Minimal',
                'font' => 'sans',
                'accent' => '#6f8a72',
                'text' => '#243128',
                'heading' => '#263b2b',
                'background' => 'background: linear-gradient(180deg, #f7fbf5 0%, #dbe7d5 100%);',
            ],
            'rose_modern' => [
                'name' => 'Rose Modern',
                'font' => 'serif',
                'accent' => '#be6f75',
                'text' => '#3b2326',
                'heading' => '#743b41',
                'background' => 'background: linear-gradient(180deg, #fff7f7 0%, #f4d6d8 100%);',
            ],
            'night_luxe' => [
                'name' => 'Night Luxe',
                'font' => 'serif',
                'accent' => '#d6b56d',
                'text' => '#f8efd9',
                'heading' => '#fff7df',
                'background' => 'background: radial-gradient(circle at top, #36445c 0%, #111827 62%, #080b12 100%);',
            ],
        ];
    }

    private static function getFonts(): array
    {
        return [
            'serif' => [
                'name' => 'Elegant Serif',
                'family' => 'Georgia, "Times New Roman", serif',
            ],
            'sans' => [
                'name' => 'Modern Sans',
                'family' => 'Arial, Helvetica, sans-serif',
            ],
            'poppins' => [
                'name' => 'Poppins',
                'family' => '"Poppins", Arial, sans-serif',
                'import' => '@import url("https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap");',
            ],
        ];
    }

    private static function getColors(): array
    {
        return [
            'accent' => ['#b4874b', '#6f8a72', '#be6f75', '#d6b56d', '#7a5d47'],
            'text' => ['#34251b', '#243128', '#3b2326', '#f8efd9', '#111827'],
        ];
    }

    private static function qrBlock(float $x, float $y, string $accent): string
    {
        return <<<HTML
        <div class="qr-slot" style="left: {$x}%; top: {$y}%; border-color: {$accent};">
            [[QR_CODE]]
        </div>
HTML;
    }

    private static function percentage($value): float
    {
        return max(0, min(100, (float) $value));
    }

    private static function cleanColor(string $color): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', $color) ? $color : '#7a5d47';
    }

    private static function invitationLabel(string $title): string
    {
        $normalized = strtolower($title);

        return match (true) {
            str_contains($normalized, 'wisuda') || str_contains($normalized, 'graduation') => 'Graduation Invitation',
            str_contains($normalized, 'seminar') || str_contains($normalized, 'workshop') => 'Seminar Invitation',
            str_contains($normalized, 'ulang tahun') || str_contains($normalized, 'birthday') => 'Birthday Invitation',
            str_contains($normalized, 'rapat') || str_contains($normalized, 'meeting') => 'Meeting Invitation',
            str_contains($normalized, 'reuni') || str_contains($normalized, 'reunion') => 'Reunion Invitation',
            str_contains($normalized, 'launching') || str_contains($normalized, 'grand opening') => 'Event Invitation',
            default => 'Event Invitation',
        };
    }

    private static function titleLines(string $title): array
    {
        $title = trim($title) ?: 'Acara';

        if (mb_strlen($title) <= 26) {
            return [$title];
        }

        $words = preg_split('/\s+/', $title);
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = trim($current . ' ' . $word);
            if ($current !== '' && mb_strlen($candidate) > 24 && count($lines) < 2) {
                $lines[] = $current;
                $current = $word;
                continue;
            }
            $current = $candidate;
        }

        if ($current !== '') {
            $lines[] = $current;
        }

        return array_slice($lines, 0, 3);
    }

    private static function mainTitleHtml(array $lines, string $accent): string
    {
        return collect($lines)->map(function ($line) use ($accent) {
            $class = $line === '&' ? 'amp' : 'line';
            $style = $line === '&' ? ' style="color: ' . e($accent) . ';"' : '';

            return '<span class="' . $class . '"' . $style . '>' . e($line) . '</span>';
        })->implode('');
    }
}
