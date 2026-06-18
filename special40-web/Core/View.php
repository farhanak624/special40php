<?php

namespace Core;

use App\Configs\Project;
use Exception;
use Library\Tools\Debug;
use Throwable;
use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Error\SyntaxError;
use Twig\Extension\DebugExtension;
use Twig\Loader\FilesystemLoader;

class View
{

    /**
     * Render a standard PHP view
     *
     * @param string $view The view file path
     * @param array $args Variables to pass to the view
     * @throws Exception
     */
    public static function render(string $view, array $args = []): void
    {
        extract($args, EXTR_SKIP);
        $file = dirname(__DIR__) . "/App/Views/$view";  // relative to Core directory
        if (is_readable($file)) {
            require $file;
        } else {
            throw new Exception("View file '$view' not found", 404);
        }
    }

    /**
     * Load available Twig extensions from a specific directory
     *
     * @return array
     */
    private static function getAvailableExtensions(): array
    {
        $extensionFolder = dirname($_SERVER['DOCUMENT_ROOT']) . '/Library/Twig/Extensions';

        $extensions = [];
        $check = [];
        if (is_dir($extensionFolder)) {
            $files = scandir($extensionFolder);

            foreach ($files as $file) {
                if ($file === '.' || $file === '..') {
                    continue;
                }
                $extension = str_replace('.php', '', $file);

                $fullClassName = 'Library\Twig\Extensions\\'.$extension;
                $check[] = $fullClassName;
                if (class_exists($fullClassName)) {
                    $extensions[] = new $fullClassName();
                }
            }
        }
        return $extensions;
    }

    /**
     * Process a Twig template and return the resulting HTML
     *
     * @param string $template
     * @param array $args
     * @return string
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws LoaderError
     * @throws Throwable
     */
    private static function processTemplate(string $template, array $args = []): string
    {
        static $twig = null;
        try {
            if ($twig === null) {
                $loader = new FilesystemLoader(dirname(__DIR__) . '/App/Views');
                $twig = new Environment($loader, [
                    'debug' => true,
                ]);
                $twig->addExtension(new DebugExtension());
                foreach (static::getAvailableExtensions() as $extension) {
                    $twig->addExtension($extension);
                }
                $twig->addGlobal('ver', Project::$appVersion);
                $twig->addGlobal('common', Controller::$commonDataForView);
            }
            return $twig->render($template, $args);
        } catch (RuntimeError|SyntaxError|LoaderError|Throwable $e) {
            if ($e instanceof RuntimeError || $e instanceof SyntaxError || $e instanceof LoaderError) {
                $message = $e->getRawMessage();
                $lineNo = $e->getTemplateLine();
                $file = 'unknown';
                if($e->getSourceContext() !== null){
                    $file = $e->getSourceContext()->getPath();
                }
                throw new Exception("Error in template $file at line $lineNo: $message", 500, $e);
            }
            throw $e;
        }
    }

    /**
     * Render a Twig template and output the resulting HTML
     *
     * @param string $template
     * @param array $args
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws LoaderError
     * @throws Throwable
     */
    public static function renderTemplate(string $template, array $args = []): void
    {
        echo static::processTemplate($template, $args);
    }

    /**
     * Render a Twig template and return the resulting HTML
     *
     * @param string $template
     * @param array $args
     * @return string
     * @throws RuntimeError
     * @throws SyntaxError
     * @throws LoaderError
     * @throws Throwable
     */
    public static function getHTML(string $template, array $args = []): string
    {
        return static::processTemplate($template, $args);
    }
}

