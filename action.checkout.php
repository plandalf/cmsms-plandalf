<?php
// GPL-2.0-or-later. See docs/LICENSE.
if (!defined('CMS_VERSION')) exit;
$element = $this->element('checkout', $params);
if ($element === '') return;
$template = cmsms()->GetSmarty()->createTemplate($this->GetTemplateResource('element.tpl'));
$template->assign('element', $element);
$template->display();
