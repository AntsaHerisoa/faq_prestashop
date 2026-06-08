<?php

class AdminLdfaqCategoryController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table = 'ldfaq_category';
        $this->className = 'LdFaqCategory';
        $this->bootstrap = true;
        $this->identifier = 'id_ldfaq_category';

        parent::__construct();

        $this->position_identifier = 'id_ldfaq_category';
        $this->_orderBy = 'a.position';
        $this->_orderWay = 'ASC';
        
        $this->fields_list = [
            'id_ldfaq_category' => [
                'title' => 'ID',
                'align' => 'center',
                'class' => 'fixed-width-xs',
            ],
            'position' => [
                'title' => 'Position',
                'align' => 'center',
                'filter_key' => 'a!position',
                'position' => 'position',  // active le drag & drop
            ],
            'name' => [
                'title' => 'Name',
                'filter_key' => 'b!name',
            ],
            'active' => [
                'title' => 'Active',
                'align' => 'center',
                'active' => 'status',       // bouton on/off direct
                'type' => 'bool',
                'filter_key' => 'a!active',
                'orderby' => false,
            ],
        ];

        $this->fields_form = [
            'legend' => [
                'title' => 'Category',
            ],
            'input' => [
                [
                    'type' => 'text',
                    'label' => 'Name',
                    'name' => 'name',
                    'lang' => true,
                    'required' => true,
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
            'submit' => [
                'title' => 'Save',
            ],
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
        $this->_select = 'b.name AS name '; // pour Category (ou 'b.question' pour FAQ)
        $this->_join = 'LEFT JOIN `'._DB_PREFIX_.'ldfaq_category_lang` b
            ON (b.`id_ldfaq_category` = a.`id_ldfaq_category`
            AND b.`id_lang` = '.(int)$this->context->language->id.')';
    }
    
}