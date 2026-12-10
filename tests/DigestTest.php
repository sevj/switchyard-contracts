<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Correlation\SectionFact;
use Switchyard\Contracts\Digest\DigestPeriod;
use Switchyard\Contracts\Digest\DigestSection;
use Switchyard\Contracts\Digest\DigestSectionType;
use Switchyard\Contracts\Reference\Tone;

final class DigestTest extends TestCase
{
    public function testTheProductIsThePrefixOfTheSectionId(): void
    {
        self::assertSame('fluxx', new DigestSectionType('fluxx.runs', 'digest.runs', 'fluxx')->product());
    }

    public function testASectionIdIsPrefixedByTheProduct(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DigestSectionType('runs', 'digest.runs', 'fluxx');
    }

    public function testAPeriodContainsItsStartButNotItsEnd(): void
    {
        $period = new DigestPeriod(new \DateTimeImmutable('2026-12-09 06:00 UTC'), new \DateTimeImmutable('2026-12-10 06:00 UTC'), 'Europe/Paris');

        self::assertTrue($period->contains(new \DateTimeImmutable('2026-12-09 06:00 UTC')));
        self::assertFalse($period->contains(new \DateTimeImmutable('2026-12-10 06:00 UTC')));
    }

    public function testAPeriodEndsAfterItStarts(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DigestPeriod(new \DateTimeImmutable('2026-12-10'), new \DateTimeImmutable('2026-12-10'));
    }

    public function testAPeriodHasARealTimezone(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new DigestPeriod(new \DateTimeImmutable('2026-12-09'), new \DateTimeImmutable('2026-12-10'), 'Mars/Olympus');
    }

    public function testASectionIsQuietByDefault(): void
    {
        $section = new DigestSection('Runs', facts: [new SectionFact('Failed', '9', Tone::Bad)]);

        self::assertSame(Tone::Neutral, $section->tone);
        self::assertNull($section->table);
    }
}
