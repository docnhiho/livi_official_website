<?php

namespace App\Config;

use PHPMailer\PHPMailer\PHPMailer;

class Mail extends \Core\Config\Mail {
    public static function getInfoAccount(): PHPMailer{
        $mail = new PHPMailer(true);
        $mail->isSMTP(); //Send using SMTP
        $mail->Host = 'websomot.com'; //Set the SMTP server to send through
        $mail->SMTPAuth = true; //Enable SMTP authentication
        $mail->Username = 'info@websomot.com'; //SMTP username
        $mail->Password = 'Dn29011994@()!'; //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; //Enable implicit TLS encryption
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom('info@websomot.com', 'info@websomot.com');
        $mail->addReplyTo('info@websomot.com', 'info@websomot.com');
        return $mail;
    }
}