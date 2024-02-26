<?php

namespace App\Controller;

use App\Helper\SessionUtil;

class WebController extends \App\Base\Controller {
    public function setLanguage($lang = 'en'){
        $sessionUtil = new SessionUtil();
        $sessionUtil->set('lang', $lang);
        $this->redirect('/');
    }

}