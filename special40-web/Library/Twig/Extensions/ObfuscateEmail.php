<?php

namespace Library\Twig\Extensions;

use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class ObfuscateEmail - A Twig Extension to obfuscate an email address.
 * @package Core\TwigExtensions
 * Usage: {{ 'email@example.com'|obfuscate_email }}  {# e***l@e***e.com #}
 */
class ObfuscateEmail extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('obfuscate_email', [$this, 'obfuscateEmail']),
        ];
    }

    public function obfuscateEmail($email): array|string|null
    {
        return preg_replace('/^(.)(.*)(.@.*)$/', '$1***$2$3', $email);
    }
}