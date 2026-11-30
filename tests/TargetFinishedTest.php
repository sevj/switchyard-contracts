<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Reference\ObjectReference;
use Switchyard\Contracts\Schedule\TargetFinished;
use Switchyard\Contracts\Schedule\TargetStatus;

final class TargetFinishedTest extends TestCase
{
    public function testItCarriesWhatWasStartedAndHowItEnded(): void
    {
        $finished = new TargetFinished(new ObjectReference('fluxx', 'run', 'abc'), TargetStatus::Failed);

        self::assertSame('fluxx:run:abc', (string) $finished->started);
        self::assertSame(TargetStatus::Failed, $finished->status);
    }

    public function testARunningTargetHasNotFinished(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new TargetFinished(new ObjectReference('fluxx', 'run', 'abc'), TargetStatus::Running);
    }
}
