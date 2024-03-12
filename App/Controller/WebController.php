<?php

namespace App\Controller;

use App\Helper\SessionUtil;
use App\Config\Routes;
class WebController extends \App\Base\Controller {
    public function setLanguage($lang = 'en'){
        $sessionUtil = new SessionUtil();
        $sessionUtil->set('lang', $lang);
        // Redirect to the referrer that in the same host
        if (isset($_SERVER['HTTP_REFERER'])) {
            $referer = $_SERVER['HTTP_REFERER'];
            if (str_starts_with($referer, Routes::getBaseUrl())){
                $this->redirect($referer);
            }

        }
        $this->redirect('/');
    }

}