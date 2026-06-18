<?php
session_start();

require dirname(__DIR__) . '/vendor/autoload.php';
date_default_timezone_set(\App\Configs\Project::$timeZone);


set_error_handler(
function ($errno, $errstr, $errfile, $errline) {
        $e = new ErrorException($errstr, $errno, 0, $errfile, $errline);
    \Core\Error\Handler::exceptionHandler($e);
    }
);

try {
    $router = new Core\Router();
   /* $router->injectAppRoutes(App\Routes:: getRoutes());*/
/*    $router->add('{controller}/{action}');
    $router->add('{controller}', ['action' => 'index']);
    $router->add('', ['controller' => 'Index', 'action' => 'index']);*/
    $router->dispatch($_SERVER['QUERY_STRING']);
} catch (Throwable $e){
    \Core\Error\Handler::exceptionHandler($e);
}
?>
