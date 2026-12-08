<?php

declare(strict_types=1);

namespace App\Tests\Utils;

use App\Utils\TemperatureFormatter;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class TemperatureFormatterTest extends TestCase
{
    #[TestWith([3.4, '+3'])]
    #[TestWith([0, '0'])]
    #[TestWith([-5.5, '-6'])]
    public function test(float $temperature, string $expectedFormatted): void
    {
        $this->assertSame($expectedFormatted, TemperatureFormatter::formatTemperature($temperature));
    }
}
