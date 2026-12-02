<?php

declare(strict_types=1);

namespace App\Command;

use App\SpeechProvider\SpeechProviderRegistry;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: self::NAME)]
readonly class SpeakCommand
{
    public const string NAME = 'app:speak';

    public function __construct(private SpeechProviderRegistry $speechProviderRegistry) {}

    public function __invoke(SymfonyStyle $io): int
    {
        $io->comment($this->speechProviderRegistry->getSpeech());

        return Command::SUCCESS;
    }
}
