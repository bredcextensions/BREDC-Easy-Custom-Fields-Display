<?php
namespace Bredc\Module\EasyFields\Site\Field;

defined('_JEXEC') or die;

use Joomla\CMS\Factory;
use Joomla\CMS\Uri\Uri;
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
                ['version' => '0.9.0'],
                ['defer' => true]
            );

        $wa = Factory::getApplication()->getDocument()->getWebAssetManager();
        $wa->registerAndUseScript('mod_bredceasyfields.preview', 'mod_bredceasyfields/preview.js',
            ['version' => '0.9.0'], ['defer' => true]);
        $wa->registerAndUseStyle('mod_bredceasyfields.preview', 'mod_bredceasyfields/preview.css',
            ['version' => '0.9.0-contrast']);
        $wa->registerAndUseScript('mod_bredceasyfields.manager', 'mod_bredceasyfields/manager.js',
            ['version' => '0.9.0'], ['defer' => true]);
        $wa->registerAndUseScript('mod_bredceasyfields.transfer', 'mod_bredceasyfields/transfer.js',
            ['version' => '0.9.0'], ['defer' => true]);
        $wa->registerAndUseScript('mod_bredceasyfields.editor', 'mod_bredceasyfields/editor.js',
            ['version' => '0.9.0'], ['defer' => true]);
        $t = static fn ($key) => htmlspecialchars(Text::_('MOD_BREDCEASYFIELDS_' . $key), ENT_QUOTES, 'UTF-8');

        $site = htmlspecialchars(Uri::root() . 'index.php', ENT_QUOTES, 'UTF-8');
        return '<div data-site="' . $site . '" data-bredc-rows="' . $t('OPTIONS') . '" data-format="' . $t('V8_FORMAT') . '" data-more="' . $t('V8_MORE') . '" data-rules="' . $t('VISIBILITY')
            . '" data-look="' . $t('APPEARANCE') . '" data-sample="' . $t('SAMPLE_VALUE')
            . '" data-empty="' . $t('NO_ROWS') . '">'
            . '<button type="button" class="btn btn-outline-primary mb-3" data-bredc-open aria-expanded="false" aria-controls="bredc-live">' . $t('PREVIEW') . '</button>'
            . '<div class="bredc-manager mb-3" data-copy="' . $t('COPY') . '" data-paste="' . $t('PASTE')
            . '" data-undo="' . $t('UNDO') . '" data-duplicate="' . $t('DUPLICATE')
            . '" data-paused="' . $t('PAUSED') . '" data-copied="' . $t('COPIED') . '">'
            . '<input type="search" class="form-control" placeholder="' . $t('SEARCH') . '" aria-label="' . $t('SEARCH') . '">'
            . '<button type="button" class="btn btn-outline-secondary" data-expand>' . $t('EXPAND') . '</button>'
            . '<button type="button" class="btn btn-outline-secondary" data-collapse>' . $t('COLLAPSE') . '</button>'
            . '<small role="status"></small></div>'
            . parent::getInput()
            . '<aside id="bredc-live" hidden aria-label="' . $t('PREVIEW') . '"><header><strong>' . $t('PREVIEW') . '</strong>'
            . '<button type="button" class="btn-close" aria-label="' . $t('DISMISS') . '"></button></header>'
            . '<select class="form-select mb-2" aria-label="' . $t('PREVIEW') . '">'
            . '<option value="desktop">' . $t('ON_DESKTOP') . '</option><option value="tablet">' . $t('ON_TABLET')
            . '</option><option value="mobile">' . $t('ON_MOBILE') . '</option></select>'
            . '<div class="bredc-canvas"></div><small>' . $t('SAMPLE') . '</small></aside></div>';
    }
}
