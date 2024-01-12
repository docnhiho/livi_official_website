<?php

namespace App\Model;

class ParamGroupModel extends \App\Base\Model {

    /* ///////////////////    Table fields    /////////////////////////////// */
    public \App\Base\Model\Field\NumberField $fieldId;
    public \App\Base\Model\Field\StringField $fieldName;
    public \App\Base\Model\Field\StringField $fieldNote;


    public function __construct() {
        parent::__construct();

        $this->fieldId = $this->sf::number('id', 'Param Group ID')
            ->setIsPrimary(true)
            ->setAutoIncrement(true)
            ->createField();

        $this->fieldName = $this->sf::string('m_name', 'Tên nhóm thông số')
            ->setMaxLength(255)
            ->setNullAble(false)
            ->createField();

        $this->fieldNote = $this->sf::string('m_note', 'Ghi chú')
            ->createField();

        return $this;
    }

    public static function getTableName(): string {
        return 'param_group';
    }

}
