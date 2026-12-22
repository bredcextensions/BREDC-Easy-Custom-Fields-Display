<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$style = static function (string $key, string $base = '') use ($params, $escape): string {
    $css = trim((string) $params->get($key, ''));
    $css = $base . (strpbrk($css, '{}<>') === false ? $css : '');
    return $css === '' ? '' : ' style="' . $escape($css) . '"';
};

$mode = $params->get('presentation', 'vertical');
if (!in_array($mode, ['vertical', 'horizontal', 'table', 'cards', 'grid'], true)) {
    $mode = 'vertical';
}

$table = $mode === 'table';
$labels = (bool) $params->get('show_labels', 1);
$container = match ($mode) {
    'grid', 'cards' => 'display:grid;grid-template-columns:repeat(auto-fit,minmax(min(100%,16rem),1fr));gap:1rem;',
    'table' => 'width:100%;border-collapse:collapse;',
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
$outer = $table ? 'table' : 'div';
$row = $table ? 'tr' : 'div';
$label = $table ? 'th' : 'div';
$value = $table ? 'td' : 'div';
?>
<<?= $outer ?> class="bredc-fields bredc-fields-<?= (int) $module->id ?> bredc-<?= $mode ?>"<?= $style('container_css', $container) ?>>
    <?= $table ? '<tbody>' : '' ?>
    <?php foreach ($rows as $field) : ?>
        <<?= $row ?> class="bredc-row bredc-field-<?= (int) $field->id ?>"<?= $rowStyle ? ' style="' . $rowStyle . '"' : '' ?>>
            <?php if ($labels) : ?>
                <<?= $label ?><?= $table ? ' scope="row"' : '' ?> class="bredc-label"<?= $style('label_css', $labelStyle) ?>><?= $escape(Text::_($field->label ?: $field->title)) ?></<?= $label ?>>
            <?php endif; ?>
            <?php // Joomla field plugins prepare HTML including media and links. ?>
            <<?= $value ?> class="bredc-value"<?= $style('value_css', $valueStyle) ?>><?= $field->value ?></<?= $value ?>>
        </<?= $row ?>>
    <?php endforeach; ?>
    <?= $table ? '</tbody>' : '' ?>
</<?= $outer ?>>
