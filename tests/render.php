<?php
namespace Joomla\CMS\Dispatcher {class AbstractModuleDispatcher {protected function getLayoutData(){return $GLOBALS['data'];}}}
namespace Joomla\CMS\Language {class Text {static function _($v){return $v;}}}
namespace Joomla\Component\Fields\Administrator\Helper {class FieldsHelper {static function getFields(...$args){return array_map(fn($i)=>(object)['id'=>$i,'group_id'=>7,'label'=>'<Test>','access'=>$i===3?2:1,'value'=>['','0','','private','unselected','<b>OK</b>'][$i]],[1,2,3,4,5]);}}}
namespace {
if (ini_get('zend.assertions') != 1) {
    throw new RuntimeException('Run with -d zend.assertions=1');
}
define('_JEXEC',1);
require __DIR__ . '/../src/Helper/Design.php';
require __DIR__ . '/../src/Helper/Rules.php';
require __DIR__ . '/../src/Helper/Presentation.php';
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
$app->values['display_fields'] = [['field_id'=>5,'row_status'=>'paused'], ['field_id'=>5]];
assert(array_column($get->invoke($d)['rows'],'id') === [1,4]);
$app->values['display_fields'][0]['row_status']='active';
assert(array_column($get->invoke($d)['rows'],'id') === [5,1,4]);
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
$params->values['group_ids'] = [];
$params->values['display_fields'] = [
    (object) ['field_id'=>1, 'custom_label'=>'Cost & tax', 'label_mode'=>'show',
        'prefix'=>'<USD>', 'suffix'=>'/item', 'icon'=>'star', 'row_class'=>'sale tier-1 bad!',
        'row_css'=>'padding:3px;', 'label_css'=>'color:blue;', 'value_css'=>'font-weight:700;'],
    ['field_id'=>2, 'empty_mode'=>'fallback', 'fallback'=>'<TBC>', 'icon'=>'check', 'label_mode'=>'hide'],
    ['field_id'=>3, 'empty_mode'=>'fallback', 'fallback'=>'never show'],
    ['field_id'=>5, 'label_mode'=>'hide', 'row_css'=>'<style>', 'prefix'=>'Before'],
    ['field_id'=>1, 'custom_label'=>'Duplicate'],
];
foreach (['vertical','horizontal','table','cards','grid'] as $mode) {
    $params->values['presentation'] = $mode;
    $params->values['show_labels'] = 0;
    $layout = $get->invoke($d);
    $rows = $layout['rows'];
    $fieldOptions = $layout['fieldOptions'];
    assert(array_column($rows, 'id') === [1,2,5]);
    ob_start();
    require __DIR__ . '/../tmpl/default.php';
    $html = ob_get_clean();
    foreach (['sale tier-1','padding:3px;', 'color:red;color:blue;', 'font-weight:700;',
              'Cost &amp; tax','&lt;USD&gt;0/item', '★', '✓', '&lt;TBC&gt;', 'Before<b>OK</b>'] as $expected) {
        assert(str_contains($html, $expected), $expected);
    }
    foreach (['bad!', '<style>', '<TBC>', 'Duplicate', 'never show', 'private'] as $forbidden) {
        assert(!str_contains($html, $forbidden));
    }
    assert(substr_count($html,'class="bredc-label"') === 1);
}
$params->values['display_fields'] = [['field_id'=>2,'empty_mode'=>'keep']];
assert($get->invoke($d)['rows'][0]->value === '');
$params->values['display_fields'] = [['field_id'=>2,'empty_mode'=>'hide']];
assert($get->invoke($d) === false);
$params->values['display_fields'] = [['field_id'=>1,'icon'=>'star','custom_label'=>'Cost','value_css'=>'color:green;']];
$params->values['show_labels'] = 1;
$params->values['presentation'] = 'grid';
$params->values['container_css'] = 'padding:11px;';
$params->values['value_css'] = 'color:red;';
foreach (['ocean','forest','paper','midnight'] as $preset) {
    $params->values['design_preset'] = $preset;
    $styles = Bredc\Module\EasyFields\Site\Helper\Design::styles($params);
    assert(str_contains($styles['container_css'], 'background-color:#'));
    assert(str_contains($styles['label_css'], 'font-weight:600'));
}
foreach (['desktop'=>'3','tablet'=>'2','mobile'=>'1','gap'=>'8','padding'=>'24','margin'=>'0',
          'border_style'=>'dashed','border_width'=>'2','border_color'=>'#123456','radius'=>'14',
          'icon_color'=>'#135','icon_size'=>'22','label_align'=>'end','value_weight'=>'700',
          'value_size'=>'17','value_align'=>'center','label_size'=>'19','label_weight'=>'500'] as $k=>$v) {
    $params->values['design_'.$k]=$v;
}
$layout = $get->invoke($d);
$rows = $layout['rows'];
$fieldOptions = $layout['fieldOptions'];
foreach (['before_label','after_label','before_value','after_value'] as $pos) {
    $params->values['design_icon_position'] = $pos;
    ob_start();
    require __DIR__ . '/../tmpl/default.php';
    $html = ob_get_clean();
    foreach (['padding:24px;', 'margin:0px;', 'border-style:dashed;', 'border-width:2px;',
        'border-color:#123456;', 'border-radius:14px;', 'gap:8px;', 'color:#135;',
        'font-size:22px;', 'text-align:end;', 'font-weight:700;', 'font-size:17px;',
        'font-size:19px;', 'font-weight:500;', 'text-align:center;', 'color:red;color:green;',
        '--bredc-desktop:repeat(3', '--bredc-tablet:repeat(2', '--bredc-mobile:repeat(1'] as $expect) {
        assert(str_contains($html,$expect),$expect);
    }
    assert(strpos($html,'padding:11px') > strpos($html,'padding:24px'));
    $visible = trim(preg_replace('/\s+/', ' ', strip_tags($html)));
    assert($visible === ['before_label'=>'★ Cost 0','after_label'=>'Cost ★ 0',
        'before_value'=>'Cost ★ 0','after_value'=>'Cost 0 ★'][$pos],$visible);
    assert((strpos($html,'★') < strpos($html,'bredc-value')) === str_ends_with($pos,'label'));
}
$params->values = ['design_margin'=>'-1','design_label_color'=>'red;display:none',
    'design_border_style'=>'invalid','design_icon_size'=>'999','design_preset'=>'junk'];
$styles = Bredc\Module\EasyFields\Site\Helper\Design::styles($params);
assert($styles['container_css'] === '' && $styles['label_css'] === '' && $styles['icon_css'] === '');
$source = [1=>'0',2=>'',3=>['one','two'],4=>'Demo-0.1',5=>null,6=>[['x']]];
$match = static fn ($id,$op,$v='') => Bredc\Module\EasyFields\Site\Helper\Rules::matches(
    ['source_1'=>$id, 'operator_1'=>$op, 'expected_1'=>$v], $source);
foreach ([[1,'eq','0'], [1,'filled',''], [1,'lt','1'], [1,'gt','-1'], [2,'empty',''],
          [3,'eq','two'], [3,'ne','no'], [4,'contains','Demo'], [5,'empty','']] as $rule) {
    assert($match(...$rule));
}
foreach ([[1,'empty',''],[1,'eq','00'],[3,'ne','two'],[4,'gt','0'],[4,'contains',''],
          [9,'empty',''], [9,'ne','yes'], [6,'filled',''],[0,'eq','0'], [1,'bad','0']] as $rule) {
    assert(!$match(...$rule));
}
$row50 = ['field_id'=>5,'source_1'=>1,'operator_1'=>'eq','expected_1'=>'0',
    'source_2'=>3,'operator_2'=>'ne','expected_2'=>'secret','section_title'=>'<Title>',
    'on_mobile'=>'hide','column_span'=>'3','edge'=>'solid','edge_color'=>'#abc',
    'edge_size'=>'2','edge_radius'=>'9','field_bg'=>'#123456','align_y'=>'middle',
    'align_x'=>'center','separator'=>'dashed','width_percent'=>'75'];
$params->values=['access-view'=>true,'option'=>'com_content','view'=>'article','display_fields'=>[$row50],
    'design_mobile'=>1,'design_tablet'=>2,'design_desktop'=>4];
assert($get->invoke($d) === false);
$params->values['display_fields'][0]['match_rules']='any';
$layout = $get->invoke($d);
$rows = $layout['rows'];
$fieldOptions = $layout['fieldOptions'];
assert(array_column($rows,'id') === [5]);
foreach (['grid','cards','vertical','horizontal','table'] as $mode) {
    $params->values['presentation']=$mode;
    ob_start();
    require __DIR__ . '/../tmpl/default.php';
    $html=ob_get_clean();
    foreach (['&lt;Title&gt;','border-top-style:dashed','border-width:2px','border-color:#abc',
        'background-color:#123456','text-align:center','border-radius:9px','width:75%'] as $needle) {
        assert(str_contains($html,$needle), $needle);
    }
    assert(substr_count($html,'bredc-hide-mobile')===2);
    assert(str_contains($html,match($mode){
        'table'=>'vertical-align:middle','horizontal'=>'align-items:center',default=>'justify-content:center'
    }));
    if (in_array($mode,['grid','cards'])) {
        foreach (['mobile:1','tablet:2','desktop:3'] as $span) assert(str_contains($html,'--bredc-span-'.$span));
    }
}
$fieldOptions[5]['group_heading'] = '<Products>';
$fieldOptions[5]['group_display'] = 'closed';
$rows[] = clone $rows[0];
$rows[1]->id=6;
$fieldOptions[6]=$fieldOptions[5];
$params->values += ['design_padding_left'=>'0','design_margin_top'=>'14','design_label_size_mobile'=>'13',
    'design_label_size'=>'16','design_label_size_desktop'=>'22','design_value_size_tablet'=>'999'];
foreach (['plum'=>'#faf5ff','sand'=>'#fff7e6','slate'=>'#152c32'] as $preset=>$colour) {
    $params->values['design_preset']=$preset;
    foreach (['grid','cards','vertical','horizontal','table'] as $mode) {
        $params->values['presentation']=$mode;
        ob_start();
        require __DIR__ . '/../tmpl/default.php';
        $html=ob_get_clean();
        assert(substr_count($html,'<summary>&lt;Products&gt;</summary>')===1);
        assert(substr_count($html,'</details>')===1);
        assert(substr_count($html,'bredc-row ')===2);
        foreach ([$colour,'padding-left:0px','margin-top:14px','--bredc-size-mobile:13px',
            '--bredc-size-tablet:16px','--bredc-size-desktop:22px','bredc-group bredc-hide-mobile'] as $needle)
            assert(str_contains($html,$needle),$needle);
        assert(!str_contains($html,'999px'));
    }
}
$render = [\Bredc\Module\EasyFields\Site\Helper\Presentation::class,'render'];
$match = [\Bredc\Module\EasyFields\Site\Helper\Rules::class,'matches'];
$expand = [\Bredc\Module\EasyFields\Site\Helper\Presentation::class,'expand'];
assert($expand('{field:1}/{field:3}/{field:4}',[1=>'0',4=>'<b>OK</b>'])==='0//OK');
foreach ([
    ['money','0','USD 0.00'],['percent','12.345','12.35%'],['number','1200','1,200.00'],
    ['date','2024-02-29 00:00:00','29.02.2024'],['date','2025-02-29','original'],
    ['email','test@example.org','mailto:test@example.org'],['phone','+47 123 456','tel:+47123456'],
    ['url','https://example.org','href="https://example.org"'],['url','javascript:alert(1)','original'],
    ['image','images/a.jpg','loading="lazy"'],['image','{"imagefile":"images/a.webp#joomlaImage://a"}','src="images/a.webp"'],
    ['image','data:text/html,abc','original'],['native','0','original']
] as [$kind,$raw,$expected]) assert(str_contains($render($raw,'original',['value_format'=>$kind]),$expected),$kind);
assert($render('1234.56','',['value_format'=>'money','notation'=>'comma','currency'=>'EUR'])==='EUR 1 234,56');
$link=$render('0','',['value_format'=>'url','link_target'=>'https://example.org','link_text'=>'<Go>','link_style'=>'primary','new_window'=>'yes']);
foreach (['btn-primary','&lt;Go&gt;','noopener noreferrer'] as $part) assert(str_contains($link,$part));
$image=$render('images/a.jpg','',['value_format'=>'image','image_alt'=>'"Hi','image_width'=>'320','image_height'=>'180','image_ratio'=>'16/9','image_fit'=>'contain','image_load'=>'eager']);
foreach (['&quot;Hi','width:320px','height:180px','aspect-ratio:16/9','object-fit:contain','loading="eager"'] as $part) assert(str_contains($image,$part));
foreach (['starts'=>'De','ends'=>'mo','excludes'=>'abc','gte'=>'0','lte'=>'0'] as $op=>$want) {
    $rule=['operator_3'=>$op,'source_3'=>1,'expected_3'=>$want];
    assert($match($rule,[1=>$want==='0'?'0':'Demo']));
    assert(!$match($rule,[]));
}
$conditions=['source_1'=>1,'operator_1'=>'filled','source_2'=>2,'operator_2'=>'empty','source_3'=>1,'operator_3'=>'gte','expected_3'=>'0','source_4'=>2,'operator_4'=>'filled'];
assert(!$match($conditions,[1=>0,2=>'']));
assert($match($conditions+['match_second'=>'any'],[1=>0,2=>'']));
assert($match($conditions+['join_groups'=>'any'],[1=>0,2=>'']));
foreach (['accordion'=>'<summary class="bredc-label','tabs'=>'bredc-tabs','definition'=>'<dt class="bredc-label'] as $layout=>$needle) {
    $params->values['presentation']=$layout;
    ob_start();
    require __DIR__ . '/../tmpl/default.php';
    $html=ob_get_clean();
    assert(str_contains($html,$needle),$layout);
}
$template = [\Bredc\Module\EasyFields\Site\Helper\Presentation::class,'template'];
$opts=['prefix'=>'<','suffix'=>'!'];
assert($template('<strong>{label}</strong><br>{prefix}{value}{suffix} {field:1}/{field:3}', '<b>0</b>', 'A&B', $opts, [1=>'Zero'])
    === '<strong>A&amp;B</strong><br>&lt;<b>0</b>! Zero/');
foreach (['','<i>{value}','{value}{value}','no token','<em>{value}</mark>'] as $bad)
    assert($template($bad,'0','',$opts,[])==='&lt;0!');
assert($template('<span title="x">{value}</span>','0','',[],[])==='0');
assert($template('<img src="x">{value}','0','',[],[])==='&lt;img src=&quot;x&quot;&gt;0');
assert($template('{field:7} {value}','0','',[],[7=>'{value}'])==='{value} 0');
echo "Fixture tests passed\n";
}
