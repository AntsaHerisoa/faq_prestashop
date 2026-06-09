<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}
class LdFaq extends Module
{
    public function __construct()
    {
        $this->name = 'ldfaq';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'Dev';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = 'LD FAQ';
        $this->description = 'FAQ module';

        $this->ps_versions_compliancy = [
            'min' => '9.0.0',
            'max' => _PS_VERSION_,
        ];
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('displayFooter')
            && $this->registerHook('displayHeader')
            && $this->registerHook('displayHome')
            && $this->registerHook('moduleRoutes')
            && $this->createDatabaseTable()
            && $this->installTabs();
    }

    public function uninstall()
    {
        return parent::uninstall()
            && $this->unregisterHook('displayFooter')
            && $this->unregisterHook('displayHeader')
            && $this->unregisterHook('displayHome')
            && $this->unregisterHook('moduleRoutes')
            && $this->dropDatabaseTable()
            && $this->uninstallTabs();
    }

    public function createDatabaseTable(){
        $sql = [];

        $sql[] = "CREATE TABLE "._DB_PREFIX_."ldfaq_category (
            id_ldfaq_category INT UNSIGNED AUTO_INCREMENT,
            position INT NOT NULL DEFAULT 0,
            active TINYINT(1) NOT NULL DEFAULT 1,
            date_add DATETIME NULL,
            date_upd DATETIME NULL,
            PRIMARY KEY (id_ldfaq_category)
        );";

        $sql[] = "CREATE TABLE "._DB_PREFIX_."ldfaq_category_lang (
            id_ldfaq_category INT UNSIGNED NOT NULL,
            id_lang INT UNSIGNED NOT NULL,
            name VARCHAR(255) NOT NULL,
            link_rewrite VARCHAR(255) NOT NULL,
            PRIMARY KEY (id_ldfaq_category, id_lang),
            KEY `link_rewrite` (`link_rewrite`)
        );";

        $sql[] = "CREATE TABLE "._DB_PREFIX_."ldfaq_faq (
            id_ldfaq_faq INT UNSIGNED AUTO_INCREMENT,
            id_ldfaq_category INT UNSIGNED NULL,
            position INT NOT NULL DEFAULT 0,
            active TINYINT(1) NOT NULL DEFAULT 1,
            date_add DATETIME NULL,
            date_upd DATETIME NULL,
            PRIMARY KEY (id_ldfaq_faq)
        );";

        $sql[] = "CREATE TABLE "._DB_PREFIX_."ldfaq_faq_lang (
            id_ldfaq_faq INT UNSIGNED NOT NULL,
            id_lang INT UNSIGNED NOT NULL,
            question VARCHAR(255) NOT NULL,
            answer TEXT NOT NULL,
            PRIMARY KEY (id_ldfaq_faq, id_lang)
        );";


        foreach ($sql as $query) {
            if (!Db::getInstance()->execute($query)) {
                die(Db::getInstance()->getMsgError());

                return false;
            }
        }

        return true;
    }
    private function dropDatabaseTable()
    {
        $tables = ['ldfaq_faq_lang', 'ldfaq_faq', 'ldfaq_category_lang', 'ldfaq_category'];
        foreach ($tables as $t) {
            Db::getInstance()->execute('DROP TABLE IF EXISTS `' . _DB_PREFIX_ . $t . '`');
        }
        return true;
    }
    public function installTabs(){
       // Onglet parent (menu)
        $parent = new Tab();
        $parent->class_name = 'AdminLdfaq';
        $parent->module = $this->name;
        $parent->id_parent = (int) Tab::getIdFromClassName('IMPROVE'); // racine du menu
        $parent->icon = 'help_outline';
        foreach (Language::getLanguages(false) as $lang) {
            $parent->name[$lang['id_lang']] = 'FAQ';
        }
        if (!$parent->add()) {
            PrestaShopLogger::addLog('Erreur lors de l\'installation de l\'onglet parent FAQ', 1, null, null, null, true);
            return false;
        }
        // Sous-onglet Catégories
        $tabCat = new Tab();
        $tabCat->class_name = 'AdminLdfaqCategory';
        $tabCat->module = $this->name;
        $tabCat->id_parent = $parent->id;
        foreach (Language::getLanguages(false) as $lang) {
            $tabCat->name[$lang['id_lang']] = 'Catégories FAQ';
        }
        if (!$tabCat->add()) {
            PrestaShopLogger::addLog('Erreur lors de l\'installation de l\'onglet Catégories FAQ', 1, null, null, null, true);
            return false;
        }
        // Sous-onglet FAQ
        $tabFaq = new Tab();
        $tabFaq->class_name = 'AdminLdfaqFaq';
        $tabFaq->module = $this->name;
        $tabFaq->id_parent = $parent->id;
        foreach (Language::getLanguages(false) as $lang) {
            $tabFaq->name[$lang['id_lang']] = 'Questions FAQ';
        }
        if (!$tabFaq->add()) {
            PrestaShopLogger::addLog('Erreur lors de l\'installation de l\'onglet Questions FAQ', 1, null, null, null, true);
            return false;
        }
        return true;
    }
    
    private function uninstallTabs()
    {
        foreach (['AdminLdfaqFaq', 'AdminLdfaqCategory', 'AdminLdfaq'] as $className) {
            $idTab = (int) Tab::getIdFromClassName($className);
            if ($idTab) {
                $tab = new Tab($idTab);
                $tab->delete();
            }
        }
        return true;
    }

    public function hookDisplayFooter($params)
    {
        return $this->display(__FILE__, 'views/templates/hook/displayFooter.tpl');
    }
    
    public function hookDisplayHeader($params)
    {
        return $this->display(__FILE__, 'views/templates/hook/displayHeader.tpl');
    }

    public function hookDisplayHome($params)
    {
        return $this->display(__FILE__, 'views/templates/hook/displayHome.tpl');
    }

    /**
     * Friendly URLs:
     *   /faq                 -> controllers/front/faq.php (no category)
     *   /faq/{category-slug} -> same controller with `category` filled in
     *
     * `keywords` rules MUST match what `Tools::str2url()` can produce.
     */
    public function hookModuleRoutes($params)
    {
        return [
            'module-ldfaq-faq_category' => [
                'controller' => 'faq',
                'rule'       => 'faq/{category}',
                'keywords'   => [
                    'category' => [
                        'regexp' => '[_a-zA-Z0-9\-]+',
                        'param'  => 'category',
                    ],
                ],
                'params' => [
                    'fc'     => 'module',
                    'module' => 'ldfaq',
                    'controller' => 'faq',
                ],
            ],
            'module-ldfaq-faq' => [
                'controller' => 'faq',
                'rule'       => 'faq',
                'keywords'   => [],
                'params'     => [
                    'fc'         => 'module',
                    'module'     => 'ldfaq',
                    'controller' => 'faq',
                ],
            ],
        ];
    }
}