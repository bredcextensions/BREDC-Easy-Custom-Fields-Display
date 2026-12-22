<?php
namespace Bredc\Module\EasyFields\Site\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Form\FormField;
use Joomla\CMS\Language\Text;

final class DesignResetField extends FormField
{
    protected $type = 'DesignReset';

    protected function getInput()
    {
        Factory::getApplication()->getDocument()->getWebAssetManager()
            ->registerAndUseScript('mod_bredceasyfields.design', 'mod_bredceasyfields/design.js',
                ['version' => '0.4.0'], ['defer' => true]);

        return '<button type="button" class="btn btn-outline-secondary" data-bredc-reset id="'
            . htmlspecialchars($this->id, ENT_QUOTES, 'UTF-8') . '">'
            . Text::_('MOD_BREDCEASYFIELDS_DESIGN_RESET') . '</button>'
            . '<div class="form-text">' . Text::_('MOD_BREDCEASYFIELDS_DESIGN_HELP') . '</div>';
    }
}
