<?php
namespace Joomla\CMS\Dispatcher {class AbstractModuleDispatcher {protected function getLayoutData(){return $GLOBALS['data'];}}}
namespace Joomla\CMS\Language {class Text {static function _($v){return $v;}}}
namespace Joomla\Component\Fields\Administrator\Helper {class FieldsHelper {static function getFields(...$args){return array_map(fn($i)=>(object)['id'=>$i,'group_id'=>7,'label'=>'<Test>','access'=>$i===3?2:1,'value'=>['','0','','private','unselected','<b>OK</b>'][$i]],[1,2,3,4,5]);}}}
namespace {
if (ini_get('zend.assertions') != 1) {
    throw new RuntimeException('Run with -d zend.assertions=1');
}
define('_JEXEC',1);
require __DIR__ . '/../script.php';
$legacy = (object) [
    'field_ids' => ['3','2','1','4'],
    'field_order' => (object) array_map(fn($id) => (object) ['field_id'=>$id], [3,2,1,4]),
    'container_css' => 'padding: 11px;',
    'group_ids' => [7],
];
Mod_BredceasyfieldsInstallerScript::upgradeParams($legacy, [1,2,3,4]);
assert(array_column((array) $legacy->display_fields, 'field_id') === [3,2,1,4]);
assert(!isset($legacy->field_ids) && !isset($legacy->field_order));
assert($legacy->container_css === 'padding: 11px;' && $legacy->group_ids === [7]);
$old = (object) ['field_ids'=>[1,4,5], 'field_order'=>[['field_id'=>2],['field_id'=>5]]];
Mod_BredceasyfieldsInstallerScript::upgradeParams($old, [4,1,2,5]);
assert(array_column((array) $old->display_fields, 'field_id') === [5,4,1]);
$groupsOnly = (object) ['field_order'=>[['field_id'=>4]],'group_ids'=>[7]];
Mod_BredceasyfieldsInstallerScript::upgradeParams($groupsOnly, [4]);
assert((array) $groupsOnly->display_fields === []);

require __DIR__ . '/../src/Dispatcher/Dispatcher.php';
class Site {
 public $values=['option'=>'com_content','view'=>'article','display_fields'=>[['field_id'=>1],['field_id'=>2],['field_id'=>3],['field_id'=>5]],'access-view'=>true,'label_css'=>'color:red;'];
 function get($k,$d=null){return $this->values[$k]??$d;}
 function getCmd($k,$d=null){return $this->get($k,$d);}
 function getInt($k){return 42;}
 function getItem($id){return (object)['id'=>42,'params'=>$this,'access'=>1,'category_access'=>1];}
 function getAuthorisedViewLevels(){return [1];}
 function __call($n,$a){return $this;}
}
$app=$input=$params=new Site;
$data=compact('app','input','params');
$d=new Bredc\Module\EasyFields\Site\Dispatcher\Dispatcher;
$get=new ReflectionMethod($d,'getLayoutData');
$rows=$get->invoke($d)['rows'];
assert(array_column($rows,'id')===[1,5]);
$module=(object)['id'=>123];
ob_start();require __DIR__ . '/../tmpl/default.php';$html=ob_get_clean();
foreach(['>0<','&lt;Test&gt;','<b>OK</b>','style="color:red;"','bredc-fields-123'] as $s)assert(str_contains($html,$s));
foreach(['view'=>'category','access-view'=>false,'display_fields'=>[],'task'=>'edit'] as $k=>$v){
 $old=$app->values;$app->values[$k]=$v;assert($get->invoke($d)===false);$app->values=$old;
}
$app->values['display_fields'] = [['field_id'=>5],['field_id'=>1],['field_id'=>5],['field_id'=>0]];
assert(array_column($get->invoke($d)['rows'],'id') === [5,1]);
$app->values['display_fields'] = [['field_id'=>1]];
assert(array_column($get->invoke($d)['rows'],'id') === [1]);
$app->values['display_fields'] = [['field_id'=>3]];
assert($get->invoke($d) === false);
$app->values['group_ids'] = [7];
$app->values['display_fields'] = [(object)['field_id'=>5], ['field_id'=>3], ['field_id'=>5]];
$rows = $get->invoke($d)['rows'];
assert(array_column($rows,'id') === [5,1,4]);
$app->values['display_fields'] = [];
assert(array_column($get->invoke($d)['rows'],'id') === [1,4,5]);
foreach (['vertical','horizontal','grid','cards','table'] as $mode) {
    foreach ([0,1] as $labels) {
        $params->values['presentation'] = $mode;
        $params->values['show_labels'] = $labels;
        ob_start();
        require __DIR__ . '/../tmpl/default.php';
        $html = ob_get_clean();
        assert(str_contains($html, 'bredc-' . $mode));
        assert(substr_count($html, 'class="bredc-label"') === 3 * $labels);
        assert(substr_count($html, 'class="bredc-value"') === 3);
        assert(str_contains($html, '<table ') === ($mode === 'table'));
        assert(str_contains($html, '<th scope="row"') === ($mode === 'table' && (bool) $labels));
    }
}
echo "Fixture tests passed\n";
}
