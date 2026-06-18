<?php

namespace Library\Twig\Extensions;

use DateTime;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;

/**
 * Class TimeDifferenceInHumanReadableFormat - A Twig Extension to display the time difference between two dates in a human-readable format.
 * @package Core\TwigExtensions
 * Usage: {{ '2021-01-01 00:00:00'|time_diff }}  {# 1 year ago #}
 */
class TimeDifferenceInHumanReadableFormat extends AbstractExtension {
    public function getFilters(): array
    {
        return [
            new TwigFilter('time_diff', [$this, 'timeDifference']),
        ];
    }

    /**
     * @throws \DateMalformedStringException
     */
    public function timeDifference($date1, $date2 = 'now'): string
    {
        $time1 = new DateTime($date1);
        $time2 = new DateTime($date2);
        $interval = $time2->diff($time1);

        $isFuture = $time1 > $time2;

        if ($interval->y) {
            return $isFuture ? 'in ' . $interval->y . ' years' : $interval->y . ' years ago';
        } elseif ($interval->m) {
            return $isFuture ? 'in ' . $interval->m . ' months' : $interval->m . ' months ago';
        } elseif ($interval->d) {
            return $isFuture ? 'in ' . $interval->d . ' days' : $interval->d . ' days ago';
        } elseif ($interval->h) {
            return $isFuture ? 'in ' . $interval->h . ' hours' : $interval->h . ' hours ago';
        } elseif ($interval->i) {
            return $isFuture ? 'in ' . $interval->i . ' minutes' : $interval->i . ' minutes ago';
        } else {
            return $isFuture ? 'in a few seconds' : 'just now';
        }
    }
}