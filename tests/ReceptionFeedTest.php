<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Inbound\FeedItem;
use Switchyard\Contracts\Inbound\FeedSource;
use Switchyard\Contracts\Reference\ObjectReference;

final class ReceptionFeedTest extends TestCase
{
    #[Test]
    public function aFeedSourceIsAPartnersSource(): void
    {
        $source = new FeedSource('supplier_orders', 'supplier', 'files', 'Supplier orders', 12);

        self::assertSame(['supplier_orders', 'supplier', 'files', 12], [$source->name, $source->partner, $source->channel, $source->waiting]);

        $this->expectExceptionMessage('"Supplier" is not a partner key');
        new FeedSource('supplier_orders', 'Supplier', 'files', 'Supplier orders');
    }

    #[Test]
    public function aFeedSourceNeedsANameAndNoNegativeBacklog(): void
    {
        foreach ([['', 0, 'needs a name'], ['orders', -1, 'fewer than 0']] as [$name, $waiting, $message]) {
            try {
                new FeedSource($name, 'supplier', 'files', 'Orders', $waiting);
                self::fail($message);
            } catch (\InvalidArgumentException $exception) {
                self::assertStringContainsString($message, $exception->getMessage());
            }
        }
    }

    #[Test]
    public function aFeedItemPointsAtItsReceptionWithoutItsContent(): void
    {
        $item = new FeedItem('01je4x', 'supplier_orders', new \DateTimeImmutable('2026-11-29 08:00:00'), new ObjectReference('tollbooth', 'reception', '01je4x'), size: 2048, metadata: ['name' => 'orders-0800.csv']);

        self::assertSame('tollbooth:reception:01je4x', (string) $item->reference);
        self::assertSame('orders-0800.csv', $item->metadata['name']);

        $this->expectExceptionMessage('negative size');
        new FeedItem('01je4x', 'supplier_orders', new \DateTimeImmutable(), new ObjectReference('tollbooth', 'reception', '01je4x'), size: -1);
    }
}
