<?php

namespace App\Base\Model;

abstract class Category extends \App\Base\Model implements \App\Base\Model\Part\AvataIF {

    use \App\Base\Model\Part\AvataTrait;
    use \App\Base\Model\Part\SeoTrait;
    use \App\Base\Model\Part\ParentChildTrait;

    const VALUE_STATUS__READY = 'ready';

    public Field\NumberField $fieldId;
    public Field\StringField $fieldTitle;
    public Field\StringField $fieldStatus;
    public Field\NumberField $fieldView;

    public function __construct() {
        parent::__construct();

        $this->fieldId = $this->sf::number('id', 'ID danh mục')
            ->setIsPrimary(true)
            ->setAutoIncrement(true)
            ->createField();

        $this->fieldTitle = $this->sf::string('m_title', 'Tên danh mục')
            ->setMaxLength(100)
            ->createField();

        $this->fieldStatus = $this->sf::string('m_status', 'Trạng thái')
            ->setEnum([
                self::VALUE_STATUS__READY => 'Sẵn sàng'
            ])
            ->createField();

        $this->fieldView = $this->sf::number('m_view', 'Lượt xem')
            ->setDefault(0)
            ->createField();
    }
}
