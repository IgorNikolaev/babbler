<?php

declare(strict_types=1);

namespace App\SpeechProvider;

trait NameTrait
{
    public function getName(): string
    {
        return (string) preg_replace('/^.*\\\\|Provider$/', '', $this::class);
    }
}
