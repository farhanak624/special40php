<?php

namespace Library\Email;

use App\Configs\Email as Config;
use App\ResponseCodes;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class Mailer
{


    /**
     * @param string|array $to
     * @param string $subject
     * @param string $message
     * @param array $cc
     * @param array $bcc
     * @param array $attachment
     * @param bool $throwError
     * @return bool
     * @throws Exception
     * @throws \Exception
     */
    public static function sendEmail(string|array $to, string $subject, string $message, array $cc = [], array $bcc = [], array $attachment=[], bool $throwError = true): bool
    {
        $credentials = Config::getEmailCredentials();
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPDebug = 0;
        $mail->Host = $credentials['server'];
        $mail->SMTPSecure = $credentials['protocol'];
        $mail->Port = $credentials['port'];
        $mail->SMTPAuth = true;
        $mail->Username = $credentials['email'];
        $mail->Password = $credentials['password'];
        $mail->setFrom($credentials['email'], $credentials['from']);
        if(is_array($to)) {
            foreach ($to as $email) {
                if ($email != "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $mail->addAddress($email);
                }
            }
        }else{
            $mail->addAddress($to);
        }
        if(!empty($cc)){
            foreach ($cc as $email) {
                if ($email != "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $mail->addCC($email);
                }
            }
        }
        if(!empty($bcc)){
            foreach ($bcc as $email) {
                if ($email != "" && filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $mail->addBCC($email);
                }
            }
        }
        $mail->isHTML();
        if(!empty($attachment)){
            foreach ($attachment as $name => $file) {
                $mail->addAttachment($file, $name);
            }
        }
        $mail->Subject = $subject;
        $mail->Body = $message;
        if (!$mail->send()) {
            if ($throwError) {
                throw new \Exception(' Error occurred while sending email to ' . $to, ResponseCodes::$internalError['code']);
            }
            return false;
        } else {
            return true;
        }
    }


}
