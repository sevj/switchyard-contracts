<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Reference\ObjectReference;
use Switchyard\Contracts\Signal\AlertType;
use Switchyard\Contracts\Signal\Measure;
use Switchyard\Contracts\Signal\SignalEvent;
use Switchyard\Contracts\Signal\SignalKind;

final class AlertTypeTest extends TestCase
{
    public function testTheProductIsThePrefixOfTheId(): void
    {
        $type = new AlertType('fluxx.run.failed', SignalKind::Event, 'alert_type.run_failed', 'fluxx');

        self::assertSame('fluxx', $type->product());
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalidIds(): iterable
    {
        yield 'no product prefix' => ['failed'];
        yield 'upper case' => ['fluxx.Run.failed'];
        yield 'empty word' => ['fluxx..failed'];
        yield 'dash' => ['fluxx.run-failed'];
    }

    #[DataProvider('invalidIds')]
    public function testAnIdIsDotSeparatedLowerCaseWords(string $id): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new AlertType($id, SignalKind::Event, 'label', 'fluxx');
    }

    public function testOnlyAStateTypeHasAMeasure(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new AlertType('tollbooth.deploy.breaking_change', SignalKind::Event, 'label', 'tollbooth', measure: new Measure('%', true, 5.0));
    }

    public function testASignalChecksItsType(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new SignalEvent('Run failed', new ObjectReference('fluxx', 'run', '01JDZ4K7'), 'failed');
    }
}
