<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class LdFaqFaqModuleFrontController extends ModuleFrontController
{
   // public $php_self = 'faq';

    public function init()
    {
        parent::init();
        // Let PrestaShop use a "column-less" full-width layout
        $this->setTemplate('module:ldfaq/views/templates/front/faq.tpl');
    }

    public function initContent()
    {
        parent::initContent();

        $idLang = (int) $this->context->language->id;
        $categorySlug = Tools::getValue('category');

        $currentCategory = null;
        $faqs = [];

        if ($categorySlug) {
            $currentCategory = LdFaqCategory::getByLinkRewrite($categorySlug, $idLang, true);

            if (!$currentCategory) {
                // Unknown slug -> 404
                Tools::redirect('index.php?controller=404');
            }

            $faqs = $this->getFaqsByCategory((int) $currentCategory['id_ldfaq_category'], $idLang);
        } else {
            $faqs = $this->getAllFaqs($idLang);
        }

        $categories = LdFaqCategory::getCategories($idLang, true);

        $this->context->smarty->assign([
            'ldfaq_categories'       => $categories,
            'ldfaq_current_category' => $currentCategory,
            'ldfaq_faqs'             => $faqs,
            'ldfaq_index_url'        => $this->context->link->getModuleLink('ldfaq', 'faq'),
        ]);
    }

    public function getBreadcrumbLinks()
    {
        $breadcrumb = parent::getBreadcrumbLinks();

        $breadcrumb['links'][] = [
            'title' => $this->module->l('FAQ', 'faq'),
            'url'   => $this->context->link->getModuleLink('ldfaq', 'faq'),
        ];

        $slug = Tools::getValue('category');
        if ($slug) {
            $cat = LdFaqCategory::getByLinkRewrite($slug, (int) $this->context->language->id, true);
            if ($cat) {
                $breadcrumb['links'][] = [
                    'title' => $cat['name'],
                    'url'   => $this->context->link->getModuleLink('ldfaq', 'faq', ['category' => $cat['link_rewrite']]),
                ];
            }
        }

        return $breadcrumb;
    }

    private function getAllFaqs($idLang)
    {
        $sql = 'SELECT f.`id_ldfaq_faq`, f.`id_ldfaq_category`, f.`position`,
                       fl.`question`, fl.`answer`,
                       cl.`name` AS category_name, cl.`link_rewrite` AS category_slug
                FROM `'._DB_PREFIX_.'ldfaq_faq` f
                INNER JOIN `'._DB_PREFIX_.'ldfaq_faq_lang` fl
                    ON (fl.`id_ldfaq_faq` = f.`id_ldfaq_faq` AND fl.`id_lang` = '.(int) $idLang.')
                LEFT JOIN `'._DB_PREFIX_.'ldfaq_category` c
                    ON (c.`id_ldfaq_category` = f.`id_ldfaq_category`)
                LEFT JOIN `'._DB_PREFIX_.'ldfaq_category_lang` cl
                    ON (cl.`id_ldfaq_category` = f.`id_ldfaq_category` AND cl.`id_lang` = '.(int) $idLang.')
                WHERE f.`active` = 1
                  AND (c.`active` = 1 OR c.`id_ldfaq_category` IS NULL)
                ORDER BY f.`position` ASC';

        return Db::getInstance()->executeS($sql) ?: [];
    }

    private function getFaqsByCategory($idCategory, $idLang)
    {
        $sql = 'SELECT f.`id_ldfaq_faq`, f.`position`,
                       fl.`question`, fl.`answer`
                FROM `'._DB_PREFIX_.'ldfaq_faq` f
                INNER JOIN `'._DB_PREFIX_.'ldfaq_faq_lang` fl
                    ON (fl.`id_ldfaq_faq` = f.`id_ldfaq_faq` AND fl.`id_lang` = '.(int) $idLang.')
                WHERE f.`active` = 1
                  AND f.`id_ldfaq_category` = '.(int) $idCategory.'
                ORDER BY f.`position` ASC';

        return Db::getInstance()->executeS($sql) ?: [];
    }
}
