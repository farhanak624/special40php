<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class NumberToWords - A Twig Extension to convert a number to words.
 * @package Core\TwigExtensions
 * Usage: {{ 100 | number_to_words }}   {# one hundred #}
 */
class NumberToWords extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('number_to_words', [$this, 'numberToWords']),
        ];
    }

    public function numberToWords($number): false|string
    {
        $f = new \NumberFormatter('en', \NumberFormatter::SPELLOUT);
        return $f->format($number);
    }
}