<?php
class AdminLdfaqFaqController extends ModuleAdminController{
    public function __construct()
    {
        $this->table = 'ldfaq_faq';
        $this->className = 'LdFaqFaq';
        $this->bootstrap = true;

        parent::__construct();

        $this->fields_list = [
            'id_ldfaq_faq' => ['title' => 'ID'],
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
                        'query' => LdFaqCategory::getCategories($this->context->language->id),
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
    }
}