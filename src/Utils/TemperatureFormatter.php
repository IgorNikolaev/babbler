<?php

declare(strict_types=1);

namespace App\Utils;

final class TemperatureFormatter
{
    public static function formatTemperature(float $temperature): string
    {
        $rounded = (int) round($temperature);

        $formatted = (string) $rounded;

        if ($rounded > 0) {
            $formatted = '+' . $formatted;
        }

        return $formatted;
    }
}
