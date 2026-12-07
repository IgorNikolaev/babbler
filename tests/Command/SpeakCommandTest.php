<?php

declare(strict_types=1);

namespace App\Tests\Command;

use App\Babbler;
use App\Command\SpeakCommand;
use App\SpeechProvider\SpeechProviderRegistry;
use Override;
use PHPUnit\Framework\Attributes\DisableReturnValueGenerationForTestDoubles;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Console\Tester\CommandTester;

#[DisableReturnValueGenerationForTestDoubles]
final class SpeakCommandTest extends TestCase
{
    private MockObject&Babbler $babbler;

    private MockObject&SpeechProviderRegistry $speechProviderRegistry;

    private CommandTester $command;

    #[Override]
    protected function setUp(): void
    {
        parent::setUp();

        $this->command = new CommandTester(new SpeakCommand(
            $this->babbler = $this->createMock(Babbler::class),
            $this->speechProviderRegistry = $this->createMock(SpeechProviderRegistry::class),
        ));
    }

    /**
     * @param array<string, mixed> $input
     * @param array<string> $expectedProviders
     */
    #[TestWith([[], []])]
    #[TestWith([['providers' => ['foo']], ['foo']])]
    public function testWithoutMute(array $input, array $expectedProviders): void
    {
        $speech = 'test_speech';

        $this->speechProviderRegistry->expects($this->once())->method('aggregateSpeeches')->with($expectedProviders)->willReturn($speech);

        $this->babbler->expects($this->once())->method('speak')->with($speech);

        $this->command->execute($input);
        $this->command->assertCommandIsSuccessful($speech);
    }

    public function testWithMute(): void
    {
        $speech = 'test_speech';

        $this->speechProviderRegistry->expects($this->once())->method('aggregateSpeeches')->willReturn($speech);

        $this->babbler->expects($this->never())->method('speak');

        $this->command->execute(['--mute' => true]);
        $this->command->assertCommandIsSuccessful($speech);
    }
}
