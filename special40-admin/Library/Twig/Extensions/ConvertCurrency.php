<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class ConvertCurrency - A Twig Extension to convert currency.
 * @package Core\TwigExtensions
 * Usage: {{ 100 | convert_currency('USD', 'EUR', 0.85) }}   {# 85.00 EUR #}
 */
class ConvertCurrency extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('convert_currency', [$this, 'convertCurrency']),
        ];
    }

    public function convertCurrency($amount, $from, $to, $rate): string
    {
        return sprintf('%.2f %s', $amount * $rate, $to);
    }
}