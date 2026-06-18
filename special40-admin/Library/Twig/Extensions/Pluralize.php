<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class Pluralize, A Twig Extension to pluralize a string.
 * @package Core\TwigExtensions
 * Usage: {{ count }} {{ 'item' | pluralize(count, 'item', 'items') }}
 */
class Pluralize extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('pluralize', [$this, 'pluralize']),
        ];
    }

    public function pluralize($count, $singular, $plural) {
        return $count == 1 ? $singular : $plural;
    }
}