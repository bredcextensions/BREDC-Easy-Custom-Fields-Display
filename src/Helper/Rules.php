<?php
namespace Bredc\Module\EasyFields\Site\Helper;

defined('_JEXEC') or die;

final class Rules
{
    public static function matches(array $options, array $sources): bool
    {
        $groups = [];
        foreach ([1,3] as $start) {
            $result = self::group($options,$sources,$start);
            if ($result !== null) $groups[] = $result;
        }
        return !$groups || (($options['join_groups'] ?? 'all') === 'any'
            ? in_array(true,$groups,true) : !in_array(false,$groups,true));
    }

    private static function group(array $options, array $sources, int $start): ?bool
    {
        $checks = [];
        foreach ([$start, $start+1] as $n) {
            $op = $options['operator_' . $n] ?? 'off';
            if ($op === 'off' || $op === '') {
                continue;
            }
            $key = (int) ($options['source_' . $n] ?? 0);
            // A missing or inaccessible field never satisfies a negative or empty test.
            if (!$key || !array_key_exists($key, $sources)) {
                $checks[] = false;
                continue;
            }
            $raw = $sources[$key];
            $values = [];
            foreach (is_array($raw) ? $raw : [$raw] as $value) {
                if ($value !== null && !is_scalar($value)) {
                    $checks[] = false;
                    continue 2;
                }
                if (trim((string) $value) !== '') {
                    $values[] = trim((string) $value);
                }
            }
            $expected = trim((string) ($options['expected_' . $n] ?? ''));
            $checks[] = match ($op) {
                'empty' => !$values,
                'filled' => (bool) $values,
                'eq' => in_array($expected, $values, true),
                'ne' => $values && !in_array($expected, $values, true),
                'contains' => $expected !== '' && array_filter($values, static fn ($v) => str_contains($v, $expected)),
                'starts' => $expected !== '' && array_filter($values, static fn ($v) => str_starts_with($v, $expected)),
                'ends' => $expected !== '' && array_filter($values, static fn ($v) => str_ends_with($v, $expected)),
                'excludes' => $values && $expected !== '' && !array_filter($values, static fn ($v) => str_contains($v, $expected)),
                'gte','lte' => is_numeric($expected) && array_filter($values, static fn ($v) =>
                    is_numeric($v) && ($op === 'gte' ? $v >= $expected : $v <= $expected)),
                'gt', 'lt' => is_numeric($expected) && array_filter($values, static fn ($v) =>
                    is_numeric($v) && ($op === 'gt' ? $v > $expected : $v < $expected)),
                default => false,
            };
        }
        return !$checks ? null : (($options[$start === 1 ? 'match_rules' : 'match_second'] ?? 'all') === 'any'
            ? in_array(true, $checks, true) : !in_array(false, $checks, true));
    }

    public static function decoration(array $o, string $mode, $params): array
    {
        $classes = '';
        $row = $cell = $align = '';
        $grid = in_array($mode, ['grid', 'cards'], true);
        $span = $o['column_span'] ?? '1';
        foreach (['mobile', 'tablet', 'desktop'] as $device) {
            if (($o['on_' . $device] ?? '') === 'hide') {
                $classes .= ' bredc-hide-' . $device;
            }
            if ($grid && preg_match('/^[2-6]$/D', $span)) {
                $columns = (int) $params->get('design_' . $device, 0);
                $row .= '--bredc-span-' . $device . ':' . min((int) $span, max(1, min(6, $columns))) . ';';
            }
        }
        if ($grid && $span === 'full') {
            $row .= 'grid-column:1/-1;';
        } elseif ($grid && preg_match('/^[2-6]$/D', $span)) {
            $classes .= ' bredc-span';
        }
        $width = (string) ($o['width_percent'] ?? '');
        if (in_array($width, ['25','33','50','66','75','100'], true)) {
            $rule = 'width:' . $width . '%;box-sizing:border-box;';
            if ($mode === 'table') {
                $cell .= $rule;
            } else {
                $row .= $rule;
            }
        }
        $x = $o['align_x'] ?? '';
        if (in_array($x, ['start','center','end'], true)) {
            $align .= "text-align:$x;";
            $row .= 'justify-self:' . $x . ';';
            if ($width && $width !== 'auto' && $mode !== 'table') {
                $row .= match ($x) {
                    'center' => 'margin-inline:auto;',
                    'end' => 'margin-inline-start:auto;',
                    default => 'margin-inline-end:auto;',
                };
            }
        }
        $y = $o['align_y'] ?? '';
        if (in_array($y, ['top','middle','bottom'], true)) {
            $flex = ['top'=>'flex-start', 'middle'=>'center', 'bottom'=>'flex-end'][$y];
            if ($mode === 'table') {
                $align .= "vertical-align:$y;";
            } elseif ($mode === 'horizontal') {
                $row .= "align-items:$flex;";
            } else {
                $row .= "display:flex;flex-direction:column;justify-content:$flex;";
            }
        }
        $edge = $o['edge'] ?? '';
        if (in_array($edge, ['solid','dotted','dashed','none'], true)) {
            $row .= 'border-style:' . $edge . ';border-width:1px;';
        }
        foreach (['field_bg'=>'background-color','edge_color'=>'border-color'] as $key=>$property) {
            if (preg_match('/^#(?:[a-f0-9]{3}|[a-f0-9]{6})$/iD', $o[$key] ?? '')) {
                $row .= $property . ':' . $o[$key] . ';';
            }
        }
        foreach (['edge_size'=>['border-width',20], 'edge_radius'=>['border-radius',100]] as $name=>[$property,$max]) {
            if (preg_match('/^\d{1,3}$/D', $o[$name] ?? '') && (int) $o[$name] <= $max) {
                $row .= $property . ':' . (int) $o[$name] . 'px;';
            }
        }
        if ($mode === 'table' && $edge !== '' && $edge !== 'inherit') {
            $classes .= ' bredc-framed';
        }
        return [$classes, $row, $cell, $align];
    }
}
