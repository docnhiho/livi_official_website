<?php

namespace App\Controller;

class RecruitmentController extends \App\Base\Controller {

    public function index() {
        $view = new \App\View\Recruitment\main();
        $this->view($view);
    }
}