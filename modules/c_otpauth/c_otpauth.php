<?php
/**
* 2007-2025 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2025 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

if (!defined('_PS_VERSION_')) {
    exit;
}

class C_otpauth extends Module
{
    public function __construct()
    {
        $this->name = 'c_otpauth';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'M7A';
        $this->need_instance = 0;

        /**
         * Set $this->bootstrap to true if your module is compliant with bootstrap (PrestaShop 1.6)
         */
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('c_otpauth');
        $this->description = $this->l('One Time Password Authentication');

        $this->confirmUninstall = $this->l('');

        $this->ps_versions_compliancy = array('min' => '8.2', 'max' => '9.0');
    }

    /**
     * Don't forget to create update methods if needed:
     * http://doc.prestashop.com/display/PS16/Enabling+the+Auto-Update
     */
    public function install()
    {
        include(dirname(__FILE__).'/sql/install.php');

        return parent::install() &&
            $this->registerHook('header') &&
            $this->createTable();
    }

    public function uninstall()
    {
        include(dirname(__FILE__).'/sql/uninstall.php');

        return parent::uninstall();
    }

    public function hookHeader()
    {
        // Only load assets on login page to keep site fast
        if ($this->context->controller->php_self == 'authentication' || $this->context->controller->php_self == 'order') {
            $this->context->controller->addCSS($this->_path . 'views/css/front.css');
            $this->context->controller->addJS($this->_path . 'views/js/front.js');
            $ajax_link = $this->context->link->getModuleLink('c_otpauth', 'ajax', array('ajax' => 1));
            Media::addJsDef([
                    'cOtpUrl' => $ajax_link,
                    'cOtpLang' => [
                    'invalid_mobile' => $this->l('Please enter a valid mobile number.'),
                    'invalid_code' => $this->l('Please enter the complete 5-digit code.'),
                    'network_error' => $this->l('Network error occurred.'),
                    'resend_btn' => $this->l('Resend Code'),
                    'sending' => $this->l('Sending...')
                ]
            ]);
        }
    }
}
