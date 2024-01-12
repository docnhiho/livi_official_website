<?php
namespace App\Helper\Lang\Common;
class LangEN implements \App\Helper\Lang\CommonIF {
    public function loginBtn(): string {
        return 'Login';
    }


    /**
     * @inheritDoc
     */
    public function registerBtn(): string {
        return 'Register';
    }
}