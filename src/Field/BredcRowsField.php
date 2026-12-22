<?php
namespace Bredc\Module\EasyFields\Site\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\Field\SubformField;

final class BredcRowsField extends SubformField
{
    protected $type = 'BredcRows';

    protected function getInput()
    {
        Factory::getApplication()->getDocument()->getWebAssetManager()
            ->registerAndUseScript(
                'mod_bredceasyfields.rows',
                'mod_bredceasyfields/rows.js',
                ['version' => 'auto'],
                ['defer' => true]
            );

        return '<div data-bredc-rows>' . parent::getInput() . '</div>';
    }
}
