<?php
/**
 * NOTICE OF LICENSE
 *
 *  @author    PensoPay A/S
 *  @copyright 2019 PensoPay
 *  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 *
 *  E-mail: support@pensopay.com
 */

if (!defined('_PS_VERSION_')) {
    exit;
}
function upgrade_module_1_1_1($module)
{
    if (_PS_VERSION_ >= '8.0.1') {
        Hook::registerHook($module, 'displayAdminOrder', null);
    }
    return true;
}