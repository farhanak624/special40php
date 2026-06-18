<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class CurrencyFormatter - A Twig Extension to format a number as currency.
 * @package Core\TwigExtensions
 * Usage: {{ 100 | format_currency('USD') }}   {# $100.00 #}
 */
class CurrencyFormatter extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('format_currency', [$this, 'formatCurrency']),
        ];
    }

    public function formatCurrency($number, $currency = 'USD'): false|string
    {
        $formatter = new \NumberFormatter('en_US', \NumberFormatter::CURRENCY);
        return $formatter->formatCurrency($number, $currency);
    }
}