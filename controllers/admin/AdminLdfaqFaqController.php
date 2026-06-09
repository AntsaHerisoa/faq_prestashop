<?php

class AdminLdfaqFaqController extends ModuleAdminController{
    public function __construct()
    {
        $this->table = 'ldfaq_faq';
        $this->className = 'LdFaqFaq';
        $this->bootstrap = true;
        $this->identifier = 'id_ldfaq_faq';
        
        parent::__construct();

        $this->fields_list = [
            'id_ldfaq_faq' => [
                'title' => 'ID',
                'align' => 'center',
                'class' => 'fixed-width-xs',
            ],
            'position' => [
                'title' => 'Position',
                'align' => 'center',
                'width' => 'auto',
                'filter_key' => 'a!position',
                'position' => 'position',  // active le drag & drop
            ],
            'question' => [
                'title' => 'Question',
                'filter_key' => 'b!question',
                'class' => 'fixed-width-lg',  // important : préfixe l'alias du JOIN
            ],
            'category_name' => [
                'title' => 'Catégorie',
                'filter_key' => 'cl!name',
            ],
           
            'active' => [
                'title' => 'Active',
                'align' => 'center',
                'active' => 'status',       // bouton on/off direct
                'type' => 'bool',
                'filter_key' => 'a!active',
                'orderby' => false,
            ]
        ];
        $this->fields_form = [
            'legend' => ['title' => 'FAQ'],
            'input' => [
                [
                    'type' => 'text',
                    'label' => 'Question',
                    'name' => 'question',
                    'lang' => true,
                    'required' => true,
                ],
                [
                    'type' => 'textarea',
                    'label' => 'Answer',
                    'name' => 'answer',
                    'lang' => true,
                    'autoload_rte' => true,
                ],
                [
                    'type' => 'select',
                    'label' => 'Category',
                    'name' => 'id_ldfaq_category',
                    'options' => [
                        'query' => \LdFaqCategory::getCategories($this->context->language->id),
                        'id' => 'id_ldfaq_category',
                        'name' => 'name'
                    ],
                    'required' => false,
                ],
                [
                    'type' => 'text',
                    'label' => 'Position',
                    'name' => 'position',
                ],
                [
                    'type' => 'switch',
                    'label' => 'Active',
                    'name' => 'active',
                    'values' => [
                        ['id' => 'active_on', 'value' => 1],
                        ['id' => 'active_off', 'value' => 0],
                    ],
                ],
            ],
            'submit' => ['title' => 'Save'],
        ];
        $this->addRowAction('edit');
        $this->addRowAction('delete');
        $this->bulk_actions = [
            'delete' => [
                'text' => 'Supprimer la sélection',
                'confirm' => 'Confirmer la suppression ?',
                'icon' => 'icon-trash',
            ],
        ];
        $this->lang = false; // important : la liste passe par la table principale
        $this->_select = 'b.question AS question, cl.name AS category_name'; // pour Category (ou 'b.question' pour FAQ)
        $this->_join = '
        LEFT JOIN `'._DB_PREFIX_.'ldfaq_faq_lang` b
            ON (b.`id_ldfaq_faq` = a.`id_ldfaq_faq`
            AND b.`id_lang` = '.(int)$this->context->language->id.')
        LEFT JOIN `'._DB_PREFIX_.'ldfaq_category_lang` cl
            ON (cl.`id_ldfaq_category` = a.`id_ldfaq_category`
            AND cl.`id_lang` = '.(int)$this->context->language->id.')';
        $this->position_identifier = 'id_ldfaq_faq';
        $this->_orderBy = 'a.position';
        $this->_orderWay = 'ASC';
    }

    public function setMedia($isNewTheme = false)
    {
        parent::setMedia($isNewTheme);
        $this->addCSS($this->module->getPathUri().'views/css/admin.css');
    }
}