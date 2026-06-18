<?php

namespace App\Controllers;

use Core\Controller;
use Core\Logger\SQLite\Logger;
use Core\View;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;
use function json_decode;
use function json_encode;

class ErrorLog extends Controller{
    
   use AccessControls\PublicAccess;

    /**
     * @throws \Throwable
     * @throws SyntaxError
     * @throws RuntimeError
     * @throws LoaderError
     */
    public function getAction (): void
    {
       $log = new Logger();
       $data = $log->getErrors($_GET['limit'] ?? 0);
       View::renderTemplate('error-pages/log.twig', [
           'logs' => json_decode(json_encode($data), true)
       ]);
   }
   
}
