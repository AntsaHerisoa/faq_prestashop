<?php
class AdminLdfaqController extends ModuleAdminController
{
    public function initContent()
    {
        Tools::redirectAdmin($this->context->link->getAdminLink('AdminLdfaqFaq'));
    }
}