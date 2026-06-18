<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace Core\Error;


use App\Configs\Error as ErrorConfig;
use App\ResponseCodes;
use Core\Controller;
use Core\Logger\SQLite\Logger;
use Core\View;
use ErrorException;
use Throwable;

class Handler
{

    use Utilities;

    /**
     * Custom error handler
     *
     * @throws ErrorException
     */
    public static function errorHandler(int $level, string $message, string $file, int $line): void
    {
        throw new ErrorException($message, $level, 0, $file, $line);
    }


    /**
     * @throws Throwable
     */
    public static function exceptionHandler(Throwable $ex): void
    {
        print_r($ex->getMessage()."-".$ex->getFile()."-".$ex->getLine());exit();
        $code = $ex->getCode();
        $log = new Logger();

        if ($code != ResponseCodes::$notFound['code'] || ErrorConfig::$log404Errors) {
            $log->insertError($ex);
        }

        $error = static::processErrorMessage($ex);

        if (Controller::$ajaxRequest || (isset($_SERVER['HTTP_ACCEPT']) && $_SERVER['HTTP_ACCEPT'] === 'application/json')) {
            echo Controller::generateResponseJson($error['code'], '', $error['msg']);
        } else {
            if ($error['code'] == ResponseCodes::$notAuthorized['code'] || $error['code'] == ResponseCodes::$notAuthenticated['code']) {
                header('location:/authentication/login');
            }
            $language = Controller::getLanguage();
            $template = static::getTemplateForErrorCode($code, $language);
            if ($template) {
                View::renderTemplate($template);
            }
        }
        exit();
    }

}

