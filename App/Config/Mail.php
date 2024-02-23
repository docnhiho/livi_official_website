<?php

namespace App\Config;

use PHPMailer\PHPMailer\PHPMailer;

class Mail extends \Core\Config\Mail {
    public static function getInfoAccount(): PHPMailer{
        $mail = new PHPMailer(true);
        $mail->isSMTP(); //Send using SMTP
        $mail->Host = 'livi.local'; //Set the SMTP server to send through
        $mail->SMTPAuth = true; //Enable SMTP authentication
        $mail->Username = 'info@livi.local'; //SMTP username
        $mail->Password = 'livi123456789@()!'; //SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; //Enable implicit TLS encryption
        $mail->Port = 465;
        $mail->CharSet = 'UTF-8';

        $mail->setFrom('info@livi.local', 'info@livi.local');
        $mail->addReplyTo('info@livi.local', 'info@livi.local');
        return $mail;
    }
}