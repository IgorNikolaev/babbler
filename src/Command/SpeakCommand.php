<?php

declare(strict_types=1);

namespace App\Command;

use App\Babbler;
use App\SpeechProvider\SpeechProviderRegistry;
use Symfony\Component\Console\Attribute\Argument;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(name: self::NAME)]
readonly class SpeakCommand
{
    public const string NAME = 'app:speak';

    public function __construct(private Babbler $babbler, private SpeechProviderRegistry $speechProviderRegistry) {}

    /**
     * @param array<string> $providers
     */
    public function __invoke(
        SymfonyStyle $io,
        #[Argument] array $providers = [],
        #[Option(shortcut: 'm')] bool $mute = false,
    ): int {
        $speech = $this->speechProviderRegistry->aggregateSpeeches($providers);

        $io->comment($speech);

        if (!$mute) {
            $this->babbler->speak($speech);
        }

        return Command::SUCCESS;
    }
}
