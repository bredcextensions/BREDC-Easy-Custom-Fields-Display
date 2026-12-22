<?php
namespace Bredc\Module\EasyFields\Site\Dispatcher;

defined('_JEXEC') or die;

use Bredc\Module\EasyFields\Site\Helper\Rules;
use Bredc\Module\EasyFields\Site\Helper\Presentation;
use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\Component\Fields\Administrator\Helper\FieldsHelper;

final class Dispatcher extends AbstractModuleDispatcher
{
    private static bool $preparing = false;

    protected function getLayoutData(): array|false
    {
        $data = parent::getLayoutData();
        $input = $data['input'];
        $id = $input->getInt('id');
        $selected = [];
        foreach ((array) $data['params']->get('display_fields', []) as $entry) {
            $key = (int) (((array) $entry)['field_id'] ?? 0);
            if ($key > 0) {
                $selected[$key] ??= (array) $entry;
            }
        }

        $groups = array_filter(array_map('intval', (array) $data['params']->get('group_ids', [])));

        // Avoid article and plugin work when every explicit row is paused.
        if (!$groups && !array_filter($selected, static fn ($r) => ($r['row_status'] ?? '') !== 'paused')) {
            return false;
        }
        if (self::$preparing || (!$selected && !$groups) || $id < 1
            || $input->getCmd('option') !== 'com_content'
            || $input->getCmd('view') !== 'article'
            || $input->getCmd('task', '') !== '') {
            return false;
        }

        $model = $data['app']->bootComponent('com_content')->getMVCFactory()
            ->createModel('Article', 'Site');
        try {
            $article = $model->getItem($id);
        } catch (\Exception $exception) {
            if (in_array($exception->getCode(), [403, 404], true)) {
                return false;
            }
            throw $exception;
        }

        if (!$article || (int) $article->id !== $id || !$article->params->get('access-view')) {
            return false;
        }

        // Check both levels even if the article model is configured to show teasers.
        $levels = $data['app']->getIdentity()->getAuthorisedViewLevels();
        if (!in_array((int) $article->access, $levels) || !in_array((int) $article->category_access, $levels)) {
            return false;
        }

        self::$preparing = true;
        try {
            $fields = FieldsHelper::getFields('com_content.article', $article, true);
        } finally {
            self::$preparing = false;
        }

        $levels = array_flip(array_map('intval', $levels));
        $groupSet = array_flip($groups);
        $sources = [];
        foreach ($fields as $source) {
            if (isset($levels[(int) $source->access])) {
                $sources[(int) $source->id] = property_exists($source, 'rawvalue')
                    ? $source->rawvalue : $source->value;
            }
        }

        $eligible = [];
        foreach ($fields as $field) {
            $id = (int) $field->id;
            if ((!isset($selected[$id]) && !isset($groupSet[(int) ($field->group_id ?? 0)]))
                || !isset($levels[(int) $field->access])) {
                continue;
            }

            $options = $selected[$id] ?? [];
            if (($options['row_status'] ?? '') === 'paused' || !Rules::matches($options, $sources)) {
                continue;
            }
            $empty = !is_scalar($field->value) || trim((string) $field->value) === '';
            if ($empty && !in_array($options['empty_mode'] ?? 'hide', ['fallback', 'keep'], true)) {
                continue;
            }

            // FieldsHelper may share objects across modules. Keep overrides local.
            $copy = clone $field;
            if ($empty) {
                $copy->value = $options['empty_mode'] === 'fallback'
                    ? htmlspecialchars((string) ($options['fallback'] ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
                    : '';
            }
            foreach (['custom_label','prefix','suffix','link_target','link_text','image_alt'] as $key) {
                if (isset($options[$key]) && str_contains($options[$key], '{field:')) {
                    $options[$key] = Presentation::expand($options[$key], $sources);
                }
            }
            if (!$empty && ($options['value_format'] ?? 'native') !== 'native') {
                $copy->value = Presentation::render($sources[$id] ?? null, (string) $field->value, $options);
            }
            if (isset($selected[$id])) $selected[$id] = $options;
            $eligible[$id] = $copy;
        }
        $data['fieldSources'] = $sources;
        $data['fieldOptions'] = $selected;

        // Keep the first occurrence of each explicit row, then append group fields.
        $rows = array_replace(array_intersect_key($selected, $eligible), $eligible);
        $data['rows'] = array_values($rows);

        return $data['rows'] ? $data : false;
    }
}
