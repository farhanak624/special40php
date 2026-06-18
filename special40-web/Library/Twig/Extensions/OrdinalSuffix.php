<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;


/**
 * Class OrdinalSuffix - A Twig Extension to add an ordinal suffix to a number.
 * @package Core\TwigExtensions
 * Usage: {{ 1 | ordinal_suffix }}   {# 1st #}, {{ 2 | ordinal_suffix }}   {# 2nd #}, {{ 3 | ordinal_suffix }}   {# 3rd #}, {{ 4 | ordinal_suffix }}   {# 4th #}
 */
class OrdinalSuffix extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('ordinal_suffix', [$this, 'ordinalSuffix']),
        ];
    }

    public function ordinalSuffix($number): string
    {
        if (!in_array(($number % 100), [11, 12, 13])) {
            switch ($number % 10) {
                case 1: return $number . 'st';
                case 2: return $number . 'nd';
                case 3: return $number . 'rd';
            }
        }
        return $number . 'th';
    }
}