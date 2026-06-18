<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class FileSizeInHumanReadableFormat - A Twig Extension to format a file size in human readable format.
 * @package Core\TwigExtensions
 * Usage: {{ 1024 | format_file_size }}   {# 1.00 KB #}
 */
class FileSizeInHumanReadableFormat extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('format_file_size', [$this, 'formatFileSize']),
        ];
    }

    public function formatFileSize($bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $exp = $bytes ? floor(log($bytes) / log(1024)) : 0;
        return sprintf('%.2f %s', $bytes / pow(1024, $exp), $units[$exp]);
    }
}