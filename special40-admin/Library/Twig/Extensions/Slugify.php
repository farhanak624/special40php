<?php

namespace Library\Twig\Extensions;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class Slugify - A Twig Extension to convert a string into a slug, which is a URL-friendly version of a string.
 * @package Core\TwigExtensions
 * Usage: {{ 'This is a Blog Post Title!' | slugify }}   {# this-is-a-blog-post-title #}
 */
class Slugify extends AbstractExtension {

    public function getFilters(): array
    {
        return [
            new TwigFilter('slugify', [$this, 'slugify']),
        ];
    }

    public function slugify($string): string
    {
        return strtolower(preg_replace('/[^A-Za-z0-9-]+/', '-', trim($string)));
    }
}