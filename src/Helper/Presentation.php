<?php
namespace Bredc\Module\EasyFields\Site\Helper;

defined('_JEXEC') or die;

final class Presentation
{
    public static function expand(string $text, array $sources): string
    {
        return preg_replace_callback('/\{field:(\d+)\}/', static function ($m) use ($sources) {
            $value = $sources[(int) $m[1]] ?? '';
            return is_scalar($value) ? trim(strip_tags((string) $value)) : '';
        }, $text);
    }

    // Parse the template before inserting any dynamic text or prepared plugin output.
    public static function template(string $template, string $value, string $label, array $options, array $sources): string
    {
        $escape = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $plain = $escape($options['prefix'] ?? '') . $value . $escape($options['suffix'] ?? '');
        if (trim($template) === '' || strlen($template) > 8192 || substr_count(strtolower($template), '{value}') !== 1) {
            return $plain;
        }
        $pieces = preg_split('~(</?(?:strong|em|span|small|b|i|mark|code|sup|sub)>|<br\s*/?>|\{(?:label|value|prefix|suffix|field:\d+)\})~i', $template, -1, PREG_SPLIT_DELIM_CAPTURE);
        $stack = [];
        $out = '';
        foreach ($pieces as $i => $part) {
            if ($i % 2 === 0) {
                $out .= $escape($part);
                continue;
            }
            $token = strtolower($part);
            if ($token[0] === '<') {
                if (str_starts_with($token, '<br')) {
                    $out .= '<br>';
                    continue;
                }
                if ($token[1] === '/') {
                    if (array_pop($stack) !== substr($token, 2, -1)) return $plain;
                } else {
                    $stack[] = substr($token, 1, -1);
                }
                $out .= $token;
                continue;
            }
            $out .= match ($token) {
                '{value}' => $value,
                '{label}' => $escape($label),
                '{prefix}' => $escape($options['prefix'] ?? ''),
                '{suffix}' => $escape($options['suffix'] ?? ''),
                default => $escape(self::expand($token, $sources)),
            };
        }
        return $stack ? $plain : $out;
    }

    public static function render($raw, string $prepared, array $o): string
    {
        $format = $o['value_format'] ?? 'native';
        if ($format === 'native' || !is_scalar($raw) || trim((string) $raw) === '') {
            return $prepared;
        }
        $v = trim((string) $raw);
        $esc = static fn ($s) => htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        if (in_array($format, ['number','money','percent'], true)) {
            if (!is_numeric($v) || !is_finite((float) $v)) return $prepared;
            $digits = max(0, min(6, (int) ($o['decimals'] ?? 2)));
            $comma = ($o['notation'] ?? '') === 'comma';
            $number = number_format((float) $v, $digits, $comma ? ',' : '.', $comma ? ' ' : ',');
            return match ($format) {
                'money' => $esc($o['currency'] ?? 'USD') . ' ' . $number,
                'percent' => $number . '%',
                default => $number,
            };
        }
        if ($format === 'date') {
            if (!preg_match('/^(\d{4})-(\d\d)-(\d\d)(?:[ T].*)?$/D', $v, $m)
                || !checkdate((int) $m[2], (int) $m[3], (int) $m[1])) return $prepared;
            return match ($o['date_order'] ?? '') {
                'mdy' => "$m[2]/$m[3]/$m[1]",
                'iso' => "$m[1]-$m[2]-$m[3]",
                default => "$m[3].$m[2].$m[1]",
            };
        }
        $web = static fn ($url) => preg_match('~^https?://~i', $url) && filter_var($url, FILTER_VALIDATE_URL);
        if ($format === 'image') {
            $media = json_decode($v,true);
            $src = is_array($media) ? ($media['imagefile'] ?? '') : $v;
            if (!is_string($src)) return $prepared;
            $src = explode('#joomlaImage://', $src)[0];
            if (!$web($src) && !preg_match('~^/?[\w.-]+(?:/[\w .-]+)*\.(?:jpe?g|png|gif|avif|webp|svg)$~iD', $src)) return $prepared;
            if (!str_starts_with($src,'/') && !$web($src) && class_exists(\Joomla\CMS\Uri\Uri::class)) {
                $src = \Joomla\CMS\Uri\Uri::root() . $src;
            }
            $style = 'max-width:100%;height:auto;';
            foreach (['width','height'] as $dim) {
                $n = (int) ($o['image_' . $dim] ?? 0);
                if ($n > 0 && $n <= 4096) $style .= "$dim:$n" . 'px;';
            }
            $ratio = $o['image_ratio'] ?? '';
            if (in_array($ratio,['1/1','4/3','16/9','3/2'],true)) $style .= 'aspect-ratio:' . $ratio . ';';
            $style .= ($o['image_fit'] ?? '') === 'contain' ? 'object-fit:contain;' : 'object-fit:cover;';
            $loading = ($o['image_load'] ?? '') === 'eager' ? 'eager' : 'lazy';
            $alt = trim($o['image_alt'] ?? '') ?: (is_scalar($media['alt_text'] ?? null) ? $media['alt_text'] : '');
            return '<img src="' . $esc($src) . '" alt="' . $esc($alt) . '" loading="' . $loading . '" style="' . $style . '">';
        }
        $target = trim($o['link_target'] ?? '') ?: $v;
        $url = match ($format) {
            'url' => $web($target) ? $target : '',
            'email' => filter_var($target,FILTER_VALIDATE_EMAIL) ? 'mailto:' . $target : '',
            'phone' => preg_match('/^\+?[0-9][0-9 ().-]{2,29}$/D',$target) ? 'tel:' . preg_replace('/[^0-9+]/','',$target) : '',
            default => '',
        };
        if ($url === '') return $prepared;
        $type = $o['link_style'] ?? '';
        $class = in_array($type,['primary','secondary','outline-primary','success'],true) ? ' class="btn btn-' . $type . '"' : '';
        $new = $format === 'url' && ($o['new_window'] ?? '') === 'yes' ? ' target="_blank" rel="noopener noreferrer"' : '';
        return '<a href="' . $esc($url) . '"' . $class . $new . '>' . $esc(trim($o['link_text'] ?? '') ?: $v) . '</a>';
    }
}
