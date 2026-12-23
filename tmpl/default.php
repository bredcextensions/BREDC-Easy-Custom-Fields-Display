<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;
use Bredc\Module\EasyFields\Site\Helper\Rules;
use Bredc\Module\EasyFields\Site\Helper\Presentation;
use Bredc\Module\EasyFields\Site\Helper\Design;

$visual = Design::styles($params);
if (isset($app) && method_exists($app, 'getDocument')) {
    $app->getDocument()->getWebAssetManager()->registerAndUseStyle(
        'mod_bredceasyfields.columns', 'mod_bredceasyfields/columns.css', ['version' => '0.9.1']
    );
}

$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$style = static function (string $key, string $base = '', array $options = []) use ($params, $escape, $visual): string {
    $css = $base . ($visual[$key] ?? '');
    foreach ([$key === 'row_css' ? '' : $params->get($key, ''), $options['__alignment'] ?? '', $options[$key] ?? ''] as $part) {
        $part = trim((string) $part);
        if ($part !== '' && strpbrk($part, '{}<>') === false) {
            $css .= ($css !== '' && !str_ends_with($css, ';') ? ';' : '') . $part;
        }
    }
    return $css === '' ? '' : ' style="' . $escape($css) . '"';
};
$icons = ['info' => 'ⓘ', 'star' => '★', 'tag' => '🏷', 'check' => '✓', 'video' => '▶', 'link' => '↗', 'calendar' => '📅'];

$mode = $params->get('presentation', 'vertical');
if (!in_array($mode, ['vertical', 'horizontal', 'table', 'cards', 'grid','accordion','tabs','definition'], true)) {
    $mode = 'vertical';
}

$table = $mode === 'table';
$accordion = $mode === 'accordion';
$definition = $mode === 'definition';
$tabs = $mode === 'tabs';
if ($tabs && isset($app) && method_exists($app, 'getDocument')) {
    $app->getDocument()->getWebAssetManager()->registerAndUseScript(
        'mod_bredceasyfields.tabs', 'mod_bredceasyfields/tabs.js', ['version'=>'0.9.1'], ['defer'=>true]
    );
}
$labels = (bool) $params->get('show_labels', 1);
$container = match ($mode) {
    'grid', 'cards' => 'display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,16rem),1fr));gap:1rem;',
    'table' => $visual['container_css'] === '' ? 'width:100%;border-collapse:collapse;' : 'width:100%;border-collapse:separate;border-spacing:0;',
    default => '',
};
$rowStyle = match ($mode) {
    'cards' => 'border:1px solid #ccc;border-radius:.5rem;padding:1rem;min-width:0;overflow-wrap:anywhere;',
    'horizontal' => 'display:flex;flex-wrap:wrap;gap:.5rem 1rem;align-items:baseline;',
    'grid' => 'min-width:0;overflow-wrap:anywhere;',
    'table' => 'border-bottom:1px solid #ccc;',
    default => '',
};
$labelStyle = match ($mode) {
    'horizontal' => 'flex:0 1 12rem;font-weight:600;',
    'table' => 'text-align:start;vertical-align:top;padding:.5rem;',
    'cards', 'grid' => 'font-weight:600;',
    default => '',
};
$valueStyle = match ($mode) {
    'horizontal' => 'flex:1 1 14rem;min-width:0;overflow-wrap:anywhere;',
    'table' => 'padding:.5rem;',
    default => '',
};
$outer = $table ? 'table' : ($definition ? 'dl' : 'div');
$row = $table ? 'tr' : ($accordion ? 'details' : 'div');
$label = $table ? 'th' : ($definition ? 'dt' : ($accordion ? 'summary' : ($tabs ? 'span' : 'div')));
$value = $table ? 'td' : ($definition ? 'dd' : 'div');
// Split only after eligibility checks. Each group owns a complete table or grid.
$segments = [];
foreach ($rows as $item) {
    $settings = $fieldOptions[(int) $item->id] ?? [];
    $title = trim((string) ($settings['group_heading'] ?? ''));
    $last = array_key_last($segments);
    if ($last === null || $segments[$last]['title'] !== $title) {
        $segments[] = ['title'=>$title, 'display'=>$settings['group_display'] ?? 'fixed',
            'hidden'=>['mobile','tablet','desktop'], 'items'=>[]];
        $last = array_key_last($segments);
    }
    $segments[$last]['items'][] = $item;
    $segments[$last]['hidden'] = array_filter($segments[$last]['hidden'],
        static fn ($d) => ($settings['on_' . $d] ?? '') === 'hide');
}
foreach ($segments as $segment) :
    $accordionName = $accordion ? uniqid('bredc-') : '';
    $wrapper = '';
    if ($segment['title'] !== '') {
        $fold = in_array($segment['display'], ['open','closed'], true);
        $wrapper = $fold ? 'details' : 'section';
        $tag = $fold ? 'summary' : 'h3';
        $hidden = implode('', array_map(static fn ($d) => ' bredc-hide-' . $d, $segment['hidden']));
        echo '<' . $wrapper . ' class="bredc-group' . $hidden . '"' . ($segment['display'] === 'open' ? ' open' : '') . '>';
        echo '<' . $tag . '>' . $escape($segment['title']) . '</' . $tag . '>';
    }
?>
<<?= $outer ?> class="bredc-fields bredc-fields-<?= (int) $module->id ?> bredc-<?= $mode ?><?= $visual['responsive'] ? ' bredc-responsive' : '' ?>"<?= $style('container_css', $container) ?>>
    <?= $table ? '<tbody>' : '' ?>
    <?php foreach ($segment['items'] as $field) :
        $options = $fieldOptions[(int) $field->id] ?? [];
        [$visibility, $decoration, $labelWidth, $alignment] = Rules::decoration($options, $mode, $params);
        $heading = trim((string) ($options['section_title'] ?? ''));
        $separator = $options['separator'] ?? '';
        $line = in_array($separator, ['solid','dashed','dotted'], true);
        $show = match ($options['label_mode'] ?? 'inherit') {
            'show' => true,
            'hide' => false,
            default => $labels,
        };
        $hiddenTerm = $definition && !$show;
        $show = $show || $accordion || $tabs || $definition;
        $caption = trim((string) ($options['custom_label'] ?? ''));
        $classes = preg_grep('/^[a-zA-Z_-][a-zA-Z0-9_-]*$/', preg_split('/\s+/', trim($options['row_class'] ?? '')));
        $extra = $classes ? ' ' . implode(' ', $classes) : '';
        $symbol = $icons[$options['icon'] ?? 'none'] ?? '';
        $icon = $symbol === '' ? '' : '<span class="bredc-icon" aria-hidden="true"'
            . $style('icon_css') . '>' . $symbol . '</span>';
        $position = $visual['position'];
        if (!$show) {
            $position = str_replace('label', 'value', $position);
        }
        $before = $icon === '' ? '' : $icon . ' ';
        $after = $icon === '' ? '' : ' ' . $icon;
        ?>
        <?php if (!$accordion && !$definition && !$tabs && ($heading !== '' || $line)) : ?>
            <<?= $row ?> class="bredc-section<?= $visibility ?>">
                <?= $table ? '<td colspan="2">' : '' ?>
                <?php if ($line) : ?><hr style="border-top-style:<?= $separator ?>"><?php endif; ?>
                <?php if ($heading !== '') : ?><h3><?= $escape($heading) ?></h3><?php endif; ?>
                <?= $table ? '</td>' : '' ?>
            </<?= $row ?>>
        <?php endif; ?>
        <<?= $row ?> <?= $accordion ? 'name="' . $accordionName . '" ' : '' ?>class="bredc-row bredc-field-<?= (int) $field->id ?><?= $escape($extra) ?><?= $visibility ?>"<?= $style('row_css', $rowStyle . $decoration, $options) ?>>
            <?php $options['__alignment'] = $alignment; ?>
            <?php if ($show) : ?>
                <<?= $label ?><?= $table ? ' scope="row"' : '' ?> class="bredc-label<?= $hiddenTerm ? ' visually-hidden' : '' ?>"<?= $style('label_css', $labelStyle . $labelWidth, $options) ?>><?php
                    echo $position === 'before_label' ? $before : '';
                    echo $escape($caption !== '' ? $caption : Text::_($field->label ?: $field->title));
                    echo $position === 'after_label' ? $after : '';
                ?></<?= $label ?>>
            <?php endif; ?>
            <<?= $value ?><?= $table && !$show ? ' colspan="2"' : '' ?> class="bredc-value"<?= $style('value_css', $valueStyle, $options) ?>><?php
                if ($accordion || $definition || $tabs) {
                    if ($line) echo '<hr style="border-top-style:' . $separator . '">';
                    if ($heading !== '') echo '<h3>' . $escape($heading) . '</h3>';
                }
                // Only plugin-prepared markup (or an already escaped fallback) is HTML.
                echo $position === 'before_value' ? $before : '';
                if (trim((string) $field->value) !== '') {
                    echo Presentation::template((string) ($options['html_template'] ?? ''), (string) $field->value,
                        $caption !== '' ? $caption : Text::_($field->label ?: $field->title), $options, $fieldSources ?? []);
                }
                echo $position === 'after_value' ? $after : '';
            ?></<?= $value ?>>
        </<?= $row ?>>
    <?php endforeach; ?>
    <?= $table ? '</tbody>' : '' ?>
</<?= $outer ?>>
<?php
    if ($wrapper !== '') {
        echo '</' . $wrapper . '>';
    }
endforeach;
?>
