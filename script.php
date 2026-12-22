<?php
defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\Database\DatabaseInterface;

class Mod_BredceasyfieldsInstallerScript
{
    // Ignore old ordering-only entries. They were never individual selections.
    public static function upgradeParams(object $params, array $catalogue): void
    {
        $selected = array_fill_keys(array_filter(array_map('intval', (array) ($params->field_ids ?? []))), true);
        $ordered = [];
        foreach ((array) ($params->field_order ?? []) as $entry) {
            $id = (int) (((array) $entry)['field_id'] ?? 0);
            if (isset($selected[$id])) {
                $ordered[$id] = true;
            }
        }

        // Previously unordered selections followed Joomla's order.
        foreach ($catalogue as $id) {
            if (isset($selected[$id])) {
                $ordered[$id] = true;
            }
        }

        $rows = [];
        foreach (array_keys($ordered + $selected) as $id) {
            $rows['display_fields' . count($rows)] = ['field_id' => $id];
        }
        $params->display_fields = (object) $rows;
        unset($params->field_ids, $params->field_order);
    }

    public function postflight($type, $parent): bool
    {
        if (strtolower($type) !== 'update') {
            return true;
        }

        $db = Factory::getContainer()->get(DatabaseInterface::class);
        $db->transactionStart();
        try {
            $modules = $db->setQuery("SELECT id, params FROM #__modules WHERE client_id = 0 AND module = 'mod_bredceasyfields' FOR UPDATE")->loadObjectList();
            $catalogue = $db->setQuery("SELECT id FROM #__fields WHERE context = 'com_content.article' ORDER BY ordering, id")->loadColumn();
            foreach ($modules as $module) {
                $params = json_decode($module->params ?: '{}', false, 512, JSON_THROW_ON_ERROR);
                if (!is_object($params) || (!isset($params->field_ids) && !isset($params->field_order))) {
                    continue;
                }
                self::upgradeParams($params, $catalogue);
                $module->params = json_encode($params, JSON_THROW_ON_ERROR);
                $db->updateObject('#__modules', $module, 'id');
            }
            $db->transactionCommit();
        } catch (Throwable $error) {
            $db->transactionRollback();
            throw $error;
        }

        return true;
    }
}
