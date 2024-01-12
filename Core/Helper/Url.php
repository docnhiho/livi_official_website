<?php

namespace Core\Helper;

class Url {
    static function getFullUrl(){
        $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
        $actual_link = $protocol . "://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
        return $actual_link;
    }
}
