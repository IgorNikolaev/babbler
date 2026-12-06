<?php

declare(strict_types=1);

namespace App\SpeechProvider;

interface SpeechProviderInterface
{
    public function provideSpeech(): string;

    public function getName(): string;
}
