<?php
/**
 * MIT License
 *
 * Copyright (c) Friends Of Shops
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

$autoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
}

class SocialLogin extends Module
{
    public function __construct()
    {
        $this->name = 'sociallogin';
        $this->tab = 'front_office_features';
        $this->version = '0.1.0';
        $this->author = 'Friends Of Shops';
        $this->need_instance = 0;
        $this->bootstrap = true;
        $this->ps_versions_compliancy = [
            'min' => '9.0.0',
            'max' => _PS_VERSION_,
        ];

        parent::__construct();

        $this->displayName = $this->l('Social Login');
        $this->description = $this->l('Adds social authentication buttons to customer login and registration forms.');
    }

    public function install()
    {
        return parent::install()
            && $this->installDb()
            && $this->registerHook('displayCustomerLoginFormAfter')
            && $this->registerHook('displayPersonalInformationTop')
            && $this->registerHook('displayCustomerAccountFormTop')
            && $this->registerHook('actionFrontControllerSetMedia');
    }

    public function uninstall()
    {
        return $this->uninstallDb() && parent::uninstall();
    }

    public function hookDisplayCustomerLoginFormAfter(array $params)
    {
        return $this->renderButtons();
    }

    public function hookDisplayPersonalInformationTop(array $params)
    {
        return $this->renderButtons();
    }

    public function hookDisplayCustomerAccountFormTop(array $params)
    {
        return $this->renderButtons();
    }

    public function hookActionFrontControllerSetMedia(array $params)
    {
        if (!$this->shouldLoadButtonAssets()) {
            return;
        }

        $controller = $this->context->controller;
        $path = 'modules/' . $this->name . '/views/js/apple.js';

        if (method_exists($controller, 'registerJavascript')) {
            $controller->registerJavascript(
                'module-sociallogin-apple',
                $path,
                [
                    'position' => 'bottom',
                    'priority' => 150,
                ]
            );

            return;
        }

        $controller->addJS($this->_path . 'views/js/apple.js');
    }

    private function renderButtons()
    {
        if (!$this->active) {
            return '';
        }

        if (isset($this->context->customer) && $this->context->customer->isLogged() && !$this->context->customer->is_guest) {
            return '';
        }

        $this->context->smarty->assign([
            'sociallogin_auth_url' => $this->context->link->getModuleLink($this->name, 'auth', [], true),
            'sociallogin_is_placeholder' => true,
        ]);

        return $this->fetch('module:' . $this->name . '/views/templates/front/buttons.tpl');
    }

    private function installDb()
    {
        $sqlFile = __DIR__ . '/sql/install.sql';
        if (!is_readable($sqlFile)) {
            return false;
        }

        $sql = str_replace('PREFIX_', _DB_PREFIX_, file_get_contents($sqlFile));
        $queries = preg_split('/;\s*[\r\n]+/', $sql);

        foreach ($queries as $query) {
            $query = trim($query);
            if ($query === '') {
                continue;
            }

            if (!Db::getInstance()->execute($query)) {
                return false;
            }
        }

        return true;
    }

    private function uninstallDb()
    {
        return Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . 'social_account`');
    }

    private function shouldLoadButtonAssets()
    {
        if (!$this->active || !isset($this->context->controller)) {
            return false;
        }

        $frontController = (string) Tools::getValue('controller');
        $phpSelf = isset($this->context->controller->php_self)
            ? (string) $this->context->controller->php_self
            : '';

        $buttonPages = [
            'authentication',
            'registration',
            'order',
            'order-opc',
        ];

        return in_array($frontController, $buttonPages, true)
            || in_array($phpSelf, $buttonPages, true);
    }
}
