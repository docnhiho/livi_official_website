<?php

namespace App\Helper;

class TemplateUtil extends \Core\Helper\Template{

    public function __construct() {
        parent::__construct();
        return $this;
    }

    protected function getTemplateFolder(): string {
        return __DIR__ . '/../View/template/';
    }

}
