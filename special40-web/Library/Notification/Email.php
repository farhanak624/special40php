<?php

namespace Library\Notification;

use Core\View;
use Library\Email\Mailer;
use PHPMailer\PHPMailer\Exception;
use Throwable;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;

class Email
{


    /**
     * @throws Exception
     * @throws SyntaxError
     * @throws Throwable
     * @throws RuntimeError
     * @throws LoaderError
     */
    public static function notify(string $email, string $subject, string|array $content,bool $throwError = false): void
    {
        if(is_array($content)){
            $content = View::getHTML($content['template'],$content['data']);
        }
        Mailer::sendEmail(to: $email, subject: $subject, message: $content, throwError: $throwError);
    }
}