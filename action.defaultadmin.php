<?php
// GPL-2.0-or-later. See docs/LICENSE.
if (!defined('CMS_VERSION')) exit;
use Plandalf\Markup;

if (empty($GLOBALS['CMS_ADMIN_PAGE'])) return;
$manage = $this->CheckPermission('Modify Site Preferences');
if (!$manage && !$this->VisibleToAdminUser()) return;

if ($manage && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($params['save'])) {
    $token = $_POST[CMS_SECURE_PARAM_NAME] ?? null;
    if (!is_string($token) || empty($_SESSION[CMS_USER_KEY]) || !hash_equals($_SESSION[CMS_USER_KEY], $token)) return;
    $host = $params['host'] ?? null;
    $mode = $params['mode'] ?? null;
    if (is_string($host) && Markup::host($host) && is_string($mode) && isset(Markup::MODES[$mode])) {
        $this->SetPreference('host', strtolower($host));
        $this->SetPreference('mode', $mode);
        $this->SetPreference('everywhere', isset($params['everywhere']) ? 'yes' : 'no');
        $this->SetMessage($this->Lang('saved'));
    } else {
        $this->SetError($this->Lang('invalid'));
    }
    $this->RedirectToAdminTab();
    return;
}
$template = cmsms()->GetSmarty()->createTemplate($this->GetTemplateResource('admin.tpl'));
$template->assign('manage', $manage);
if ($manage) {
    $template->assign('start', $this->CreateFormStart($id, 'defaultadmin'));
    $template->assign('end', $this->CreateFormEnd());
    $template->assign('prefix', $id);
    $template->assign('host', $this->GetPreference('host','admin.plandalf.dev'));
    $template->assign('mode', $this->GetPreference('mode','live'));
    $template->assign('allPages', $this->GetPreference('everywhere') === 'yes');
}
$template->assign('mod',$this);
$template->assign('scriptUrl',$this->GetModuleURLPath().'/editor.js');
$template->assign('modes',Markup::MODES);
$template->assign('fields',[
    ['checkout embed timer','type','element',['checkout'=>$this->Lang('checkout'),'embed'=>$this->Lang('embed'),'timer'=>$this->Lang('timer')]],
    ['checkout embed','link','link',[]],
    ['timer','timer','slug',[]],
    ['checkout','label','label',[],$this->Lang('buy')],
    ['checkout','frame','open',Markup::OPEN],
    ['timer','frame','show',Markup::SHOW],
    ['checkout','size','size',Markup::SIZE],
    ['checkout','align','align',Markup::ALIGN],
    ['checkout','class','class',[],'plandalf-buy'],
    ['checkout','timer','optional',[]],
    ['checkout embed','mode','mode',[''=>$this->Lang('default')]+Markup::MODES],
]);
$template->display();
