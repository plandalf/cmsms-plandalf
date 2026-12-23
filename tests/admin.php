<?php
$core = __DIR__.'/../.sandbox/core/lib/smarty/Smarty.class.php';
if (!is_file($core)) exit;
define('CMS_VERSION','2.2.24');
define('CMS_SECURE_PARAM_NAME','test_field');
define('CMS_USER_KEY','test_key');
require $core;
require __DIR__.'/../Markup.php';
require __DIR__.'/../lang/en_US.php';
$CMS_ADMIN_PAGE = true;
function cmsms() {return $GLOBALS['fixture'];}
class Fixture {
    public $prefs = [], $manage = true;
    function CheckPermission($key) {return $this->manage;}
    function VisibleToAdminUser() {return true;}
    function GetSmarty() {return (new Smarty())->setCompileDir(__DIR__.'/../.sandbox');}
    function GetTemplateResource($file) {return __DIR__.'/../templates/'.$file;}
    function CreateFormStart() {return '<form>';}
    function CreateFormEnd() {return '</form>';}
    function GetModuleURLPath() {return '/modules/Plandalf';}
    function Lang($key) {return $GLOBALS['lang'][$key];}
    function GetPreference($k,$v="") {return $this->prefs[$k] ?? $v;}
    function SetPreference($k,$v) {$this->prefs[$k]=$v;}
    function SetError($e) {}
    function SetMessage($msg) {}
    function RedirectToAdminTab() {}
    function run($params) {
        $id = 'm1_';
        ob_start();
        require __DIR__.'/../action.defaultadmin.php';
        return ob_get_clean();
    }
}
$fixture = new Fixture();
$_SERVER['REQUEST_METHOD']='GET';
$html = $fixture->run([]);
foreach (['Site settings','Centred box','Floating bar','Checkout link','Site default','Save settings','Button text'] as $str) {
    if (substr_count($html,$str)!==1) throw new Exception($str);
}
$_SERVER['REQUEST_METHOD']='POST';
$_SESSION[CMS_USER_KEY]=bin2hex(random_bytes(16));
$args=['save'=>1,'host'=>'shop.plandalf.dev','mode'=>'test'];
$fixture->run($args);
if ($fixture->prefs) throw new Exception('No token');
$_POST[CMS_SECURE_PARAM_NAME]=$_SESSION[CMS_USER_KEY];
$fixture->manage=false;
if (str_contains($fixture->run($args),'Save settings') || $fixture->prefs) throw new Exception('Permission');
$fixture->manage=true;
$fixture->run(['host'=>'evil.example']+$args);
if ($fixture->prefs) throw new Exception('Host');
$fixture->run($args);
if ($fixture->prefs['mode']!=='test') throw new Exception('Save');
echo "Smarty and settings checks passed\n";
