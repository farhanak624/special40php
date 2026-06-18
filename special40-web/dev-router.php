<?php

declare(strict_types=1);

$documentRoot = __DIR__ . '/public';
$uriPath = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? '/');
$requested = realpath($documentRoot . $uriPath);
$docRootReal = realpath($documentRoot);

if (
    $uriPath !== '/'
    && $requested !== false
    && $docRootReal !== false
    && str_starts_with($requested, $docRootReal)
    && is_file($requested)
) {
    return false;
}

$_SERVER['QUERY_STRING'] = ltrim($uriPath, '/');
chdir($documentRoot);

require $documentRoot . '/index.php';
