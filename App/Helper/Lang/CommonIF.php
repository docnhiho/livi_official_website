<?php
namespace App\Helper\Lang;
interface CommonIF{
    /**
     * @return string login btn that will display in the screen
     */
    public function loginBtn(): string;

    /**
     * @return string register btn that will display in the screen
     */
    public function registerBtn(): string;
}