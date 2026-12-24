<?php

declare(strict_types=1);

namespace App\Utils;

final class TemperatureFormatter
{
    public static function formatTemperature(int $temperature): string
    {
        $formatted = (string) $temperature;

        if ($temperature > 0) {
            $formatted = '+' . $formatted;
        }

        return $formatted;
    }
}
