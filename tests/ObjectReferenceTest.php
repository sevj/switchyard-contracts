<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Reference\ObjectReference;

final class ObjectReferenceTest extends TestCase
{
    public function testAReferenceReadsBackFromItsString(): void
    {
        $reference = ObjectReference::fromString('fluxx:run:01JDZ4K7');

        self::assertSame('fluxx', $reference->product);
        self::assertSame('run', $reference->type);
        self::assertSame('01JDZ4K7', $reference->id);
        self::assertSame('fluxx:run:01JDZ4K7', (string) $reference);
        self::assertTrue($reference->equals(new ObjectReference('fluxx', 'run', '01JDZ4K7')));
    }

    public function testTheIdMayContainColons(): void
    {
        self::assertSame('command:app:import', ObjectReference::fromString('headway:job:command:app:import')->id);
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function invalid(): iterable
    {
        yield 'two parts' => ['fluxx:run'];
        yield 'upper-case product' => ['Fluxx:run:1'];
        yield 'empty type' => ['fluxx::1'];
        yield 'empty id' => ['fluxx:run:'];
    }

    #[DataProvider('invalid')]
    public function testMalformedReferencesAreRefused(string $reference): void
    {
        $this->expectException(\InvalidArgumentException::class);

        ObjectReference::fromString($reference);
    }
}
