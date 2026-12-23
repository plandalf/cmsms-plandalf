{if $manage}
{$start}
<fieldset style="padding:1em">
<legend>{$mod->Lang('settings')|escape}</legend>
<label style="display:block;margin-bottom:.8em">{$mod->Lang('host')|escape}<br>
<input style="width:100%;max-width:40em" name="{$prefix|escape}host" required value="{$host|escape}"><br>
{$mod->Lang('timer_host')|escape}</label>
<label style="display:block;margin-bottom:.8em">{$mod->Lang('default_mode')|escape}<br>
<select name="{$prefix|escape}mode">
{foreach $modes as $val=>$text}<option value="{$val|escape}"{if $mode == $val} selected{/if}>{$text|escape}</option>{/foreach}
</select><br>{$mod->Lang('hint')|escape}</label>
<label style="display:block;margin-bottom:.8em"><input type="checkbox" name="{$prefix|escape}everywhere"{if $allPages} checked{/if}> {$mod->Lang('everywhere')|escape}</label>
<button type="submit" name="{$prefix|escape}save" value="1">{$mod->Lang('save')|escape}</button>
</fieldset>
{$end}
{/if}
<fieldset id="plandalf-tags" style="padding:1em">
<legend>{$mod->Lang('create')|escape}</legend>
{foreach $fields as $row}
<div style="margin-bottom:.8em" data-for="{$row[0]|escape}"><label>{$mod->Lang($row[2])|escape}<br>
{if $row[3]}
<select data-field="{$row[1]|escape}">
{foreach $row[3] as $val=>$text}<option value="{$val|escape}">{$text|escape}</option>{/foreach}
</select>
{else}
<input style="width:100%;max-width:40em" data-field="{$row[1]|escape}" value="{$row[4]|default:''|escape}">
{/if}
</label></div>
{if $row[1] == 'type'}
<p data-for="checkout">{$mod->Lang('checkout_help')|escape}</p>
<p data-for="embed">{$mod->Lang('embed_help')|escape}</p>
<p data-for="timer">{$mod->Lang('timer_help')|escape}</p>
{/if}
{/foreach}
<p data-for="checkout timer">{$mod->Lang('timer_host')|escape}</p>
<p data-for="checkout embed">{$mod->Lang('hint')|escape}</p>
<button type="button">{$mod->Lang('create')|escape}</button>
<p role="alert" hidden>{$mod->Lang('error')|escape}</p>
<label style="display:block;margin-top:.8em">{$mod->Lang('copy')|escape}<br>
<textarea readonly rows="4" style="width:100%" id="plandalf-result"></textarea></label>
</fieldset>
<script src="{$scriptUrl|escape}"></script>
