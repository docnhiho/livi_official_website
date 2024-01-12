<?php

namespace App\Model;

class ProvinceCodeModel extends \App\Base\Model {
    public \App\Base\Model\Field\NumberField $fieldCode;
    public \App\Base\Model\Field\StringField $fieldTitle;

    public function __construct() {
        parent::__construct();
        $this->fieldCode = $this->sf::number('m_code', 'Mã tỉnh')
            ->createField();

        $this->fieldTitle = $this->sf::string('m_title', 'Tên tỉnh')
            ->createField();

        return $this;
    }

    public static function getTableName(): string {
        return 'province_code';
    }

}
