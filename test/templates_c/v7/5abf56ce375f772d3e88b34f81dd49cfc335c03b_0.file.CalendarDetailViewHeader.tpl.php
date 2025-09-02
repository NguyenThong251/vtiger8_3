<?php
/* Smarty version 4.5.5, created on 2025-08-11 21:20:38
  from '/www/wwwroot/vtiger.hoangthong.io.vn/vtigercrm/layouts/v7/modules/Users/CalendarDetailViewHeader.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_689a5ea64dffd0_92057465',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5abf56ce375f772d3e88b34f81dd49cfc335c03b' => 
    array (
      0 => '/www/wwwroot/vtiger.hoangthong.io.vn/vtigercrm/layouts/v7/modules/Users/CalendarDetailViewHeader.tpl',
      1 => 1752039682,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_689a5ea64dffd0_92057465 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_assignInScope('MODULE_NAME', $_smarty_tpl->tpl_vars['MODULE_MODEL']->value->get('name'));?><input id="recordId" type="hidden" value="<?php echo $_smarty_tpl->tpl_vars['RECORD']->value->getId();?>
" /><div class="detailViewContainer"><div class="detailViewTitle" id="prefPageHeader"></div><div class="detailViewInfo userPreferences row-fluid"><div class="details col-xs-12"><?php }
}
