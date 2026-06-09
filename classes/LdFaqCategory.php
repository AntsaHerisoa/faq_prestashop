<?php
class LdFaqCategory extends ObjectModel
{
    public $position;
    public $active;
    public $name;
    public $link_rewrite;

    public static $definition = [
        'table' => 'ldfaq_category',
        'primary' => 'id_ldfaq_category',
        'multilang' => true,
        'fields' => [
            'position' => ['type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'],
            'active' => ['type' => self::TYPE_BOOL, 'validate' => 'isBool'],

            // multilingual fields
            'name' => [
                'type' => self::TYPE_STRING,
                'lang' => true,
                'validate' => 'isGenericName',
                'required' => true,
                'size' => 255
            ],
            'link_rewrite' => [
                'type' => self::TYPE_STRING,
                'lang' => true,
                'validate' => 'isLinkRewrite',
                'required' => true,
                'size' => 255,
            ],
        ],
    ];

    public static function getCategories($idLang, $activeOnly = true)
    {
        $sql = 'SELECT c.`id_ldfaq_category`, c.`position`, cl.`name`, cl.`link_rewrite`
                FROM `'._DB_PREFIX_.'ldfaq_category` c
                LEFT JOIN `'._DB_PREFIX_.'ldfaq_category_lang` cl
                ON (c.`id_ldfaq_category` = cl.`id_ldfaq_category`
                AND cl.`id_lang` = '.(int)$idLang.')'
            .($activeOnly ? ' WHERE c.`active` = 1' : '')
            .' ORDER BY c.`position` ASC';
        return Db::getInstance()->executeS($sql);
    }

    public static function getByLinkRewrite($linkRewrite, $idLang, $activeOnly = true)
    {
        $sql = 'SELECT c.*, cl.`name`, cl.`link_rewrite`
                FROM `'._DB_PREFIX_.'ldfaq_category` c
                INNER JOIN `'._DB_PREFIX_.'ldfaq_category_lang` cl
                    ON (c.`id_ldfaq_category` = cl.`id_ldfaq_category`
                    AND cl.`id_lang` = '.(int)$idLang.')
                WHERE cl.`link_rewrite` = "'.pSQL($linkRewrite).'"'
                .($activeOnly ? ' AND c.`active` = 1' : '')
                .' LIMIT 1';
        $rows = Db::getInstance()->executeS($sql);
        return !empty($rows) ? $rows[0] : false;
    }
}