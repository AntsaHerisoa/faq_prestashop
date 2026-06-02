<?php
class LdFaqFaq extends ObjectModel
{
    public $id_ldfaq_category;
    public $position;
    public $active;

    public $question;
    public $answer;

    public static $definition = [
        'table' => 'ldfaq_faq',
        'primary' => 'id_ldfaq_faq',
        'multilang' => true,
        'fields' => [
            'id_ldfaq_category' => [
                'type' => self::TYPE_INT,
                'validate' => 'isUnsignedInt',
                'required' => false,
                'allow_null' => true
            ],
            'position' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'],
            'active' => ['type' => self::TYPE_BOOL, 'validate' => 'isBool'],

            'question' => [
                'type' => self::TYPE_STRING,
                'lang' => true,
                'validate' => 'isGenericName',
                'required' => true,
                'size' => 255
            ],

            'answer' => [
                'type' => self::TYPE_HTML,
                'lang' => true,
                'validate' => 'isCleanHtml',
                'required' => false
            ],
        ],
    ];
}