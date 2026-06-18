<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class TextTruncate, A Twig Extension to truncate a string.
 * @package Core\TwigExtensions
 * Usage: {{ 'This is a long string that needs to be truncated.' | truncate(20, '...') }}   {# This is a long str... #}
 */
class TextTruncate extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('truncate', [$this, 'truncateString']),
        ];
    }

    public function truncateString($string, $length = 30, $suffix = '...'): string
    {
        if (strlen($string) > $length) {
            return substr($string, 0, $length) . $suffix;
        }
        return $string;
    }
}
