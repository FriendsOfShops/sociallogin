<?php
/**
 * MIT License
 *
 * Copyright (c) Friends Of Shops
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

class SocialloginCallbackModuleFrontController extends ModuleFrontController
{
    /** @var bool */
    public $ssl = true;

    public function initContent()
    {
        parent::initContent();

        $this->warning[] = $this->module->l(
            'Apple Sign In callback handling is not available yet.',
            'callback'
        );

        $this->redirectToLogin();
    }

    private function redirectToLogin()
    {
        $url = $this->context->link->getPageLink('authentication', true);

        if (method_exists($this, 'redirectWithNotifications')) {
            $this->redirectWithNotifications($url);
        }

        Tools::redirect($url);
    }
}
