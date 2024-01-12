<?php

namespace App\Base\Model\Part;

use App\Base\Model\Schema\SchemaFactory;

trait SeoTrait {
    public \App\Base\Model\Field\StringField $fieldSeoTitle;
    public \App\Base\Model\Field\StringField $fieldSeoKeyword;
    public \App\Base\Model\Field\StringField $fieldSeoDescription;
    protected function initSeoTrait() {
        $this->fieldSeoTitle = SchemaFactory::string('m_seo_title', "Tiêu đề SEO")
            ->setMaxLength(500)
            ->createField();

        $this->fieldSeoKeyword = SchemaFactory::string('m_seo_keyword', "Từ khóa SEO")
            ->setMaxLength(500)
            ->createField();

        $this->fieldSeoDescription = SchemaFactory::string('m_seo_description', "Mô tả SEO")
            ->setMaxLength(500)
            ->createField();
    }
}
