<?php
/* Smarty version 4.5.5, created on 2025-08-11 10:38:10
  from '/www/wwwroot/vtiger.hoangthong.io.vn/vtigercrm/layouts/v7/modules/Vtiger/uitypes/SalutationDetailView.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6899c8123251c2_10985813',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e066f179c417cad5b78ec32c0888bc6fe7ef4d4d' => 
    array (
      0 => '/www/wwwroot/vtiger.hoangthong.io.vn/vtigercrm/layouts/v7/modules/Vtiger/uitypes/SalutationDetailView.tpl',
      1 => 1752039682,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6899c8123251c2_10985813 (Smarty_Internal_Template $_smarty_tpl) {
echo $_smarty_tpl->tpl_vars['RECORD']->value->getDisplayValue('salutationtype');?>


<?php echo $_smarty_tpl->tpl_vars['FIELD_MODEL']->value->getDisplayValue($_smarty_tpl->tpl_vars['FIELD_MODEL']->value->get('fieldvalue'),$_smarty_tpl->tpl_vars['RECORD']->value->getId(),$_smarty_tpl->tpl_vars['RECORD']->value);
}
}
