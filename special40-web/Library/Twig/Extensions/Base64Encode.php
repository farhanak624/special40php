<?php

namespace Library\Twig\Extensions;



use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class Base64Encode - A Twig Extension to encode a string to base64.
 * @package Core\TwigExtensions
 * Usage: {{ 'Hello World!' | base64_encode }}   {# SGVsbG8gV29ybGQh #}
 */
class Base64Encode extends AbstractExtension

{


    public function getFilters(): array
    {
        return [
            new TwigFilter('base64_encode', [$this, 'base64Encode']),
        ];

    }
    public function base64Encode($string): string
    {
        return base64_encode($string);
    }

}
