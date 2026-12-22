<?php
namespace Bredc\Module\EasyFields\Site\Dispatcher;

defined('_JEXEC') or die;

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
                $selected[$key] = true;
            }
        }

        $groups = array_filter(array_map('intval', (array) $data['params']->get('group_ids', [])));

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

        $eligible = [];
        foreach ($fields as $field) {
            if ((isset($selected[(int) $field->id])
                || in_array((int) ($field->group_id ?? 0), $groups, true))
                && in_array((int) $field->access, $levels)
                && is_scalar($field->value) && trim((string) $field->value) !== '') {
                $eligible[(int) $field->id] = $field;
            }
        }

        // Keep the first occurrence of each explicit row, then append group fields.
        $rows = array_replace(array_intersect_key($selected, $eligible), $eligible);
        $data['rows'] = array_values($rows);

        return $data['rows'] ? $data : false;
    }
}
