<?php
namespace App\Helper\Lang\Common;
class LangVI implements \App\Helper\Lang\CommonIF {
    public function loginBtn(): string {
        return 'Đăng nhập';
    }

    /**
     * @inheritDoc
     */
    public function registerBtn(): string {
        return 'Đăng ký';
    }
}