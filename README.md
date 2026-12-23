# Plandalf for CMS Made Simple

Add a Buy button, inline Checkout or Deadline timer in pages and templates. Sellers need a Plandalf account. Free for your first $2k in sales.

Setup guide with screenshots: https://plandalf.com/docs/websites/cms-made-simple

## Install

Target CMS Made Simple 2.2.24 with PHP 8.4. Extract the [1.0.0 ZIP](https://github.com/plandalf/cmsms-plandalf/releases/download/v1.0.0/Plandalf-1.0.0.zip) into modules/ so the main file is modules/Plandalf/Plandalf.module.php. Install Plandalf in Module Manager.

Open Extensions > Plandalf. With Modify Site Preferences permission, enter your shop host ending in .plandalf.dev and save. Deadline timers need your own shop host. The defaults are admin.plandalf.dev, Live and Load on every page off.

Add your site's address in Plandalf under Settings > Advanced > Test domains and connect a Stripe test account. Without both the checkout is live even when you choose Test.

## Create a tag

In Extensions > Plandalf choose an element, paste a Checkout link or slug, or enter a Timer slug. A link uses its final path segment. Choose display options and click Create tag. Copy the result into page source or a Smarty template on its own line, outside paragraph tags. Save and check the public page. Use URL encoding for button text and CSS class values.

    {cms_module module="Plandalf" action="checkout" link="course" label="Join%20now" frame="modal" size="standard" align="left"}
    {cms_module module="Plandalf" action="embed" link="course"}
    {cms_module module="Plandalf" action="timer" timer="spring" frame="inline"}

Malformed slugs hide elements. Check the destination yourself. Remove tags before uninstalling in Module Manager. Clear site caches after settings changes or removal.

## External service

Visitors load https://HOST/js/plandalf-sdk.js asynchronously from the configured Plandalf host once on pages with a valid element or everywhere if enabled. No API key or server requests to Plandalf. Plandalf receives browser request metadata including IP address and potentially referrer, element identifiers, interaction events and details buyers enter at Checkout. Review your consent requirements before use. [Terms](https://plandalf.com/terms-of-service) and [privacy](https://plandalf.com/privacy-policy). For content security policy see https://plandalf.com/docs/help/troubleshooting#csp.

## Checks

Tested on CMS Made Simple 2.2.24 with PHP 8.4.19 and MariaDB 11.4: installed through Module Manager, saved settings, made tags with the form and pasted them into pages with the MicroTiny editor. In Chrome at 1280 and 390 pixels wide the Buy button opens the Checkout, the inline Checkout fits its column and pages without an element load no script. After uninstalling, pages still open and leftover tags show nothing. No test payment was completed. The Deadline timer was checked with a slug that has no timer, so only its placement is tested.

GPL-2.0-or-later.
