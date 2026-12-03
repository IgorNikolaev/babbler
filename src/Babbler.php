<?php

declare(strict_types=1);

namespace App;

use Symfony\Component\Process\Process;

readonly class Babbler
{
    public function __construct(private string $command) {}

    public function speak(string $speech): void
    {
        Process::fromShellCommandline(str_replace('%speech%', $speech, $this->command))->mustRun();
    }
}
