<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class ArrayUnique - A Twig Extension to remove duplicate values from an array.
 * @package Core\TwigExtensions
 * Usage: {{ array | array_unique }}
 */
class ArrayUnique extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('array_unique', [$this, 'arrayUnique']),
        ];
    }

    public function arrayUnique($array): array
    {
        return array_unique($array);
    }
}