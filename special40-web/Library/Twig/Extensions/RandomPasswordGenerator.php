<?php

namespace Library\Twig\Extensions;


use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;

/**
 * Class RandomPasswordGenerator - A Twig Extension to generate a random password.
 * @package Core\TwigExtensions
 * Usage: {{ generate_password(8, true, true) }}, {{ generate_password(8, false, true) }}, {{ generate_password(8, true, false) }}, {{ generate_password(8, false, false) }}
 * The first argument is the length of the password, the second argument is whether to include numbers, and the third argument is whether to include special characters.
 */
class RandomPasswordGenerator extends AbstractExtension {
    public function getFunctions(): array
    {
        return [
            new TwigFunction('generate_password', [$this, 'generatePassword']),
        ];
    }

    public function generatePassword($length = 8, $numbers = true, $specialChars = true): string
    {
        $letters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $digits = '0123456789';
        $special = '!@#$%^&*()';

        $chars = $letters;
        if ($numbers) {
            $chars .= $digits;
        }
        if ($specialChars) {
            $chars .= $special;
        }

        $password = '';
        $charsLength = strlen($chars) - 1;

        for ($i = 0; $i < $length; $i++) {
            $password .= $chars[random_int(0, $charsLength)];
        }

        // Ensure password contains at least one number if $numbers is true
        if ($numbers && !preg_match('/[0-9]/', $password)) {
            $password[random_int(0, $length - 1)] = $digits[random_int(0, strlen($digits) - 1)];
        }

        // Ensure password contains at least one special character if $specialChars is true
        if ($specialChars && !preg_match('/[!@#$%^&*()]/', $password)) {
            $password[random_int(0, $length - 1)] = $special[random_int(0, strlen($special) - 1)];
        }

        return $password;
    }
}