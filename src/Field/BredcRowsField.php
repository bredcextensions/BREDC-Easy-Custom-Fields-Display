<?php
namespace Bredc\Module\EasyFields\Site\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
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
                ['version' => '0.3.0'],
                ['defer' => true]
            );

        $title = htmlspecialchars(Text::_('MOD_BREDCEASYFIELDS_OPTIONS'), ENT_QUOTES, 'UTF-8');

        return '<div data-bredc-rows="' . $title . '">' . parent::getInput() . '</div>';
    }
}
