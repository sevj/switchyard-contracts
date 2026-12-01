<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Correlation\ObjectSection;
use Switchyard\Contracts\Correlation\SectionCell;
use Switchyard\Contracts\Correlation\SectionColumn;
use Switchyard\Contracts\Correlation\SectionRow;
use Switchyard\Contracts\Correlation\SectionSeries;
use Switchyard\Contracts\Correlation\SectionTable;
use Switchyard\Contracts\Reference\Tone;

final class CausedWorkTest extends TestCase
{
    public function testTheWorstToneWins(): void
    {
        self::assertSame(Tone::Bad, Tone::worst([Tone::Running, Tone::Bad, Tone::Warning]));
        self::assertSame(Tone::Warning, Tone::worst([Tone::Running, Tone::Warning, Tone::Ok]));
        self::assertSame(Tone::Running, Tone::worst([Tone::Ok, Tone::Running]));
        self::assertSame(Tone::Neutral, Tone::worst([]));
    }

    public function testASeriesHighlightsAPartOfEachPoint(): void
    {
        $series = new SectionSeries([0, 22, 55], [0, 0, 3], '10:02', 'now');

        self::assertSame(55, $series->max());
        self::assertSame(0, (new SectionSeries([]))->max());
    }

    public function testASeriesHighlightsEveryPointOrNone(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SectionSeries([1, 2, 3], [0, 1]);
    }

    public function testAHighlightedPartCannotExceedItsPoint(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SectionSeries([1, 2], [0, 3]);
    }

    public function testASeriesCannotHoldANegativeValue(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SectionSeries([1, -2]);
    }

    public function testATableRowHasOneCellPerColumn(): void
    {
        $columns = [new SectionColumn('Step'), new SectionColumn('Calls', true)];
        $table = new SectionTable($columns, [new SectionRow([new SectionCell('hubspot_company_write'), new SectionCell('418', '/sends')])]);
        self::assertCount(1, $table->rows);

        $this->expectException(\InvalidArgumentException::class);
        new SectionTable($columns, [new SectionRow([new SectionCell('hubspot_company_write')])]);
    }

    public function testATableNeedsAColumn(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SectionTable([]);
    }

    public function testASectionCountCannotBeNegative(): void
    {
        self::assertSame(1166, (new ObjectSection('Partner calls', count: 1166))->count);

        $this->expectException(\InvalidArgumentException::class);
        new ObjectSection('Partner calls', count: -1);
    }
}
