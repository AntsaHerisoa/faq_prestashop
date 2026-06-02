<?php
class LdFaqCategory extends ObjectModel
{
    public $position;
    public $active;
    public $name;

    public static $definition = [
        'table' => 'ldfaq_category',
        'primary' => 'id_ldfaq_category',
        'multilang' => true,
        'fields' => [
            'position' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'],
            'active' => ['type' => self::TYPE_BOOL, 'validate' => 'isBool'],

            // multilingual field
            'name' => [
                'type' => self::TYPE_STRING,
                'lang' => true,
                'validate' => 'isGenericName',
                'required' => true,
                'size' => 255
            ],
        ],
    ];

    public static function getCategories($idLang, $activeOnly = true)
    {
        $sql = 'SELECT c.`id_ldfaq_category`, cl.`name`
                FROM `'._DB_PREFIX_.'ldfaq_category` c
                LEFT JOIN `'._DB_PREFIX_.'ldfaq_category_lang` cl
                ON (c.`id_ldfaq_category` = cl.`id_ldfaq_category`
                AND cl.`id_lang` = '.(int)$idLang.')'
            .($activeOnly ? ' WHERE c.`active` = 1' : '')
            .' ORDER BY c.`position` ASC';
        return Db::getInstance()->executeS($sql);
    }
}