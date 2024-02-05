<?php

namespace App\Controller;

class ELPController extends \App\Base\Controller {

    public function index() {
        $view = new \App\View\Service\ELP();
        $this->view($view);
    }
}