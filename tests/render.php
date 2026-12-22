<?php
namespace Joomla\CMS\Dispatcher {class AbstractModuleDispatcher {protected function getLayoutData(){return $GLOBALS['data'];}}}
namespace Joomla\CMS\Language {class Text {static function _($v){return $v;}}}
namespace Joomla\Component\Fields\Administrator\Helper {class FieldsHelper {static function getFields(...$args){return array_map(fn($i)=>(object)['id'=>$i,'group_id'=>7,'label'=>'<Test>','access'=>$i===3?2:1,'value'=>['','0','','private','unselected','<b>OK</b>'][$i]],[1,2,3,4,5]);}}}
namespace {
define('_JEXEC',1);
require __DIR__ . '/../src/Dispatcher/Dispatcher.php';
class Site {
 public $values=['option'=>'com_content','view'=>'article','field_ids'=>[1,2,3,5],'access-view'=>true,'label_css'=>'color:red;'];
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
foreach(['view'=>'category','access-view'=>false,'field_ids'=>[],'task'=>'edit'] as $k=>$v){
 $old=$app->values;$app->values[$k]=$v;assert($get->invoke($d)===false);$app->values=$old;
}
$app->values['group_ids'] = [7];
$app->values['field_order'] = [(object)['field_id'=>5], ['field_id'=>3], ['field_id'=>5]];
$rows = $get->invoke($d)['rows'];
assert(array_column($rows,'id') === [5,1,4]);
$app->values['field_ids'] = [];
assert(array_column($get->invoke($d)['rows'],'id') === [5,1,4]);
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
