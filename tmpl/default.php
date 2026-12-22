<?php
defined('_JEXEC') or die;

use Joomla\CMS\Language\Text;

$escape = static fn ($value) => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$style = static function (string $key) use ($params, $escape): string {
    $css = trim((string) $params->get($key, ''));
    return $css !== '' && !strpbrk($css, '{}<>') ? ' style="' . $escape($css) . '"' : '';
};
?>
<div class="bredc-fields bredc-fields-<?php echo (int) $module->id; ?>"<?php echo $style('container_css'); ?>>
    <?php foreach ($rows as $field) : ?>
        <div class="bredc-row bredc-field-<?php echo (int) $field->id; ?>">
            <?php if ($params->get('show_labels', 1)) : ?>
                <div class="bredc-label"<?php echo $style('label_css'); ?>><?php echo $escape(Text::_($field->label ?: $field->title)); ?></div>
            <?php endif; ?>
            <div class="bredc-value"<?php echo $style('value_css'); ?>><?php
                // Joomla field plugins supply prepared HTML, including media and links.
                echo $field->value;
            ?></div>
        </div>
    <?php endforeach; ?>
</div>
