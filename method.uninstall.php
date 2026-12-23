<?php
// GPL-2.0-or-later. See docs/LICENSE.
if (!defined('CMS_VERSION')) exit;
if (!isset($this)) exit;
$this->RemoveEventHandler('Core', 'ContentPostRender');
$this->RemovePreference();
