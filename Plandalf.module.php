<?php
// GPL-2.0-or-later. See docs/LICENSE.
if (!defined('CMS_VERSION')) exit;
use Plandalf\Markup;

require_once __DIR__.'/Markup.php';

class Plandalf extends CMSModule
{
    public function GetName() { return 'Plandalf'; }
    public function GetVersion() { return '1.0.0'; }
    public function MinimumCMSVersion() { return '2.2.24'; }
    public function GetAuthor() { return 'Plandalf'; }
    public function GetAuthorEmail() { return 'hello@plandalf.com'; }
    public function HasAdmin() { return true; }
    public function IsPluginModule() { return true; }
    public function GetAdminSection() { return 'extensions'; }
    public function GetAdminDescription() { return $this->Lang('description'); }
    public function GetChangeLog() { return '<p>1.0.0 (2026-12-23) Initial release.</p>'; }
    public function GetHelp() { return file_get_contents(__DIR__.'/docs/help.inc'); }
    public function GetFriendlyName() { return $this->Lang('friendly'); }
    public function GetDependencies() { return []; }

    public function VisibleToAdminUser()
    {
        return $this->CheckPermission('Modify Site Preferences') || $this->CheckPermission('Manage All Content')
            || $this->CheckPermission('Modify Any Page') || $this->CheckPermission('Add Pages');
    }

    public function DoEvent($originator, $eventname, &$params)
    {
        if ($originator === 'Core' && $eventname === 'ContentPostRender' && is_string($params['content'] ?? null)) {
            $params['content'] = Markup::script($params['content'], $this->GetPreference('host','admin.plandalf.dev'),
                $this->GetPreference('everywhere','no') === 'yes');
        }
    }

    public function element($kind, array $params)
    {
        if (!Markup::host($this->GetPreference('host','admin.plandalf.dev'))) return '';
        $args = array_intersect_key($params, array_flip(['link','label','timer','class','mode','frame','size','align']));
        foreach ($args as $key => $value) {
            if (!is_string($value)) return '';
            if (in_array($key, ['label','class'], true)) $args[$key] = rawurldecode($value);
        }
        return Markup::render($kind, $args, $this->GetPreference('mode','live'));
    }
}
