<?php

namespace Library\Email;

use App\Configs\Email as Config;
use App\ResponseCodes;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\PHPMailer;

class BasicMailer
{

    private static array $credentials;

    public function __construct()
    {
        self::$credentials = Config::getEmailCredentials();
    }

    /**
     * @throws Exception
     * @throws \Exception
     */
    public function sendEmail(string|array $to, string $subject, string $message, array $cc = [], array $bcc = [],array $attachment=[],   bool $throwError = true): bool
    {
        $mail = new PHPMailer(true);
        $mail->isSMTP();
        $mail->SMTPDebug = 0;
        $mail->Host = self::$credentials['server'];
        $mail->SMTPSecure = self::$credentials['protocol'];
        $mail->Port = self::$credentials['port'];
        $mail->SMTPAuth = true;
        $mail->Username = self::$credentials['email'];
        $mail->Password = self::$credentials['password'];
        $mail->setFrom(self::$credentials['email'], self::$credentials['from']);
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
