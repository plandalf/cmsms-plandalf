<?php
require __DIR__.'/run.php';
class cms_siteprefs {
    public static $options = [];
    static function get($name,$default) { return self::$options[$name] ?? $default; }
}
$core = __DIR__.'/../.sandbox/core/lib/classes/class.CMSModule.php';
if (file_exists($core)) require $core;
else {
    class CMSModule {
        function GetPreference($name,$default) { return cms_siteprefs::get('Plandalf_mapi_pref_'.$name,$default); }
    }
}
require __DIR__.'/../Plandalf.module.php';
$m = (new ReflectionClass(Plandalf::class))->newInstanceWithoutConstructor();
$body = '';
foreach (json_decode(stream_get_contents(STDIN),true,512,JSON_THROW_ON_ERROR) as $tag) {
    preg_match_all('/(\w+)="([^"]*)"/',$tag,$matches);
    $args = array_combine($matches[1],$matches[2]);
    $body .= $m->element($args['action'],$args);
}
foreach (['present="a-b"', 'Buy &quot;now&quot;', 'frame="slideout"', 'apply-promo="sale"', 'text-align: right',
    'size="wide"', 'class="red btn"', 'mode="test"', 'mount="a-b"', 'promo="spring"', 'frame="bar"'] as $s) {
    check(str_contains($body,$s));
}
$params = ['content'=>$body.'</body>'];
$m->DoEvent('Core','ContentPostRender',$params);
$m->DoEvent('Core','ContentPostRender',$params);
check(substr_count($params['content'],'sdk.js') === 1);
cms_siteprefs::$options['Plandalf_mapi_pref_host']='fake.example.org';
check(!$m->element('embed',['link'=>'ok']));
echo "Tags and render event passed\n";
