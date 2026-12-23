<?php
// Pure template timing with synthetic rows. Excludes CMS, plugins and database time.
require __DIR__ . '/render.php';
$module = (object) ['id' => 100];
$rows = [];
$fieldOptions = [];
$fieldSources = [];
for ($i=1; $i<=50; ++$i) {
    $rows[] = (object) ['id'=>$i, 'label'=>"Label $i", 'value'=>(string) ($i-1)];
    $fieldSources[$i] = (string) ($i-1);
    $fieldOptions[$i] = ['icon'=>'check','html_template'=>'<strong>{value}</strong> {field:2}'];
}
foreach (['vertical','horizontal','grid','cards','table','definition','accordion','tabs'] as $layoutName) {
    $params->values = ['presentation'=>$layoutName, 'show_labels'=>1, 'design_preset'=>'ocean'];
    $times = [];
    for ($pass=0; $pass<101; ++$pass) {
        $start = hrtime(true);
        ob_start();
        require __DIR__ . '/../tmpl/default.php';
        $result = ob_get_clean();
        if ($pass) $times[] = (hrtime(true)-$start) / 1e6;
        assert(substr_count($result,'bredc-row ') === 50);
        assert(str_contains($result,'<strong>0</strong> 1'));
    }
    sort($times);
    printf("%s median %.3f ms, p95 %.3f ms\n", $layoutName, ($times[49]+$times[50])/2, $times[94]);
}
