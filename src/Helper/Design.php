<?php
namespace Bredc\Module\EasyFields\Site\Helper;

defined('_JEXEC') or die;

final class Design
{
    private const PRESETS = [
        'plum' => ['#faf5ff', '#6b21a8', '#3b185c', '#d8b4fe', '#9333ea'],
        'sand' => ['#fff7e6', '#854d0e', '#422006', '#f3cc87', '#a16207'],
        'slate' => ['#152c32', '#99f6e4', '#ecfeff', '#376067', '#5eead4'],

        'paper'    => ['#ffffff', '#334155', '#182235', '#d7dde5', '#475569'],
        'ocean'    => ['#eff7ff', '#075985', '#102a43', '#a8cee9', '#0369a1'],
        'forest'   => ['#edf8f2', '#116149', '#16352b', '#afd8c3', '#127356'],
        'midnight' => ['#172338', '#93c5fd', '#f1f5f9', '#435471', '#fbbf24'],
    ];

    public static function styles($params): array
    {
        $read = static fn ($name) => trim((string) $params->get('design_' . $name, ''));
        $palette = self::PRESETS[$read('preset')] ?? [];
        $colour = static function ($name, $index) use ($read, $palette) {
            $v = $read($name);
            return preg_match('/^#(?:[\da-f]{3}|[\da-f]{6})$/iD', $v) ? $v : ($palette[$index] ?? '');
        };
        $px = static function ($name, $max, $fallback = '') use ($read) {
            $v = $read($name);
            return preg_match('/^\d{1,3}$/D', $v) && (int) $v <= $max ? (int) $v . 'px' : $fallback;
        };
        $choice = static fn ($key, $values, $fallback = '') =>
            in_array($read($key), $values, true) ? $read($key) : $fallback;
        $css = static function ($rules) {
            $out = '';
            foreach ($rules as $property => $value) {
                if ($value !== '') {
                    $out .= $property . ':' . $value . ';';
                }
            }
            return $out;
        };

        $box = [
            'background-color' => $colour('background', 0),
            'padding' => $px('padding', 200, $palette ? '16px' : ''),
            'margin' => $px('margin', 200),
            'border-style' => $choice('border_style', ['none','solid','dotted','dashed','double'], $palette ? 'solid' : ''),
            'border-width' => $px('border_width', 20, $palette ? '1px' : ''),
            'border-color' => $colour('border_color', 3),
            'border-radius' => $px('radius', 200, $palette ? '10px' : ''),
        ];
        foreach (['padding','margin'] as $kind) {
            foreach (['top','right','bottom','left'] as $side) {
                $box[$kind . '-' . $side] = $px($kind . '_' . $side, 200);
            }
        }
        $responsive = false;
        if (in_array($params->get('presentation'), ['cards', 'grid'], true)) {
            $box['gap'] = $px('gap', 100);
            foreach (['mobile', 'tablet', 'desktop'] as $breakpoint) {
                $n = $read($breakpoint);
                $fixed = preg_match('/^[1-6]$/D', $n);
                $responsive = $responsive || $fixed;
                $box['--bredc-' . $breakpoint] = $fixed
                    ? "repeat($n,minmax(0,1fr))" : 'repeat(auto-fit,minmax(min(100%,16rem),1fr))';
            }
            if ($responsive) {
                $box['grid-template-columns'] = 'var(--bredc-current, var(--bredc-mobile))';
            }
        }

        $styles = ['container_css' => $css($box), 'responsive' => $responsive];
        foreach (['label' => 1, 'value' => 2, 'icon' => 4] as $part => $index) {
            $rules = [
                'color' => $colour($part . '_color', $index),
                'font-size' => $px($part . '_size', 120),
            ];
            $sizes = [];
            foreach (['mobile','tablet','desktop'] as $device) {
                $sizes[$device] = $px($part . '_size_' . $device, 120);
            }
            if (array_filter($sizes)) {
                foreach ($sizes as $device => $size) {
                    $rules['--bredc-size-' . $device] = $size ?: ($rules['font-size'] ?: '1em');
                }
                $rules['font-size'] = 'var(--bredc-size)';
            }
            if ($part !== 'icon') {
                $rules['font-weight'] = $choice($part . '_weight', ['300','400','500','600','700','800'],
                    $palette && $part === 'label' ? '600' : '');
                $rules['text-align'] = $choice($part . '_align', ['start','center','end']);
            }
            $styles[$part . '_css'] = $css($rules);
        }
        $styles['position'] = $choice('icon_position', ['after_label','before_value','after_value'], 'before_label');
        return $styles;
    }
}
