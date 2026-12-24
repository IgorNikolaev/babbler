<?php

declare(strict_types=1);

namespace App\SpeechProvider;

interface SpeechProviderInterface
{
    /**
     * @return iterable<string>
     */
    public function provideSpeeches(): iterable;

    public function getName(): string;
}
