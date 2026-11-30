<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Link\Attribute\Link as LinkAttribute;
use Switchyard\Contracts\Link\Link;
use Switchyard\Contracts\Link\LinkActivity;
use Switchyard\Contracts\Link\LinkEnd;
use Switchyard\Contracts\Link\LinkEndType;
use Switchyard\Contracts\Link\LinkKind;
use Switchyard\Contracts\Reference\ObjectReference;

final class LinkTest extends TestCase
{
    /**
     * @return iterable<string, array{string, LinkEndType, string, ?string}>
     */
    public static function ends(): iterable
    {
        yield 'object' => ['tollbooth:source:warehouse_stock', LinkEndType::Object, 'tollbooth:source:warehouse_stock', 'tollbooth'];
        yield 'object with a colon in its id' => ['fluxx:step:run1:read', LinkEndType::Object, 'fluxx:step:run1:read', 'fluxx'];
        yield 'product' => ['product:fluxx', LinkEndType::Product, 'fluxx', 'fluxx'];
        yield 'partner' => ['partner:parcelway', LinkEndType::Partner, 'parcelway', null];
        yield 'system' => ['system:roastery_erp', LinkEndType::System, 'roastery_erp', null];
    }

    #[DataProvider('ends')]
    public function testEndsReadAndWriteTheSameString(string $written, LinkEndType $type, string $key, ?string $owner): void
    {
        $end = LinkEnd::fromString($written);

        self::assertSame($type, $end->type);
        self::assertSame($key, $end->key);
        self::assertSame($owner, $end->owner());
        self::assertSame($written, (string) $end);
    }

    public function testAnObjectEndKeepsItsReference(): void
    {
        $reference = new ObjectReference('signalbox', 'client', 'loopline');

        self::assertTrue($reference->equals(LinkEnd::object($reference)->reference ?? throw new \LogicException()));
        self::assertTrue(LinkEnd::object($reference)->equals(LinkEnd::fromString('signalbox:client:loopline')));
    }

    /**
     * @return iterable<string, array{string}>
     */
    public static function badEnds(): iterable
    {
        yield 'one word' => ['parcelway'];
        yield 'unknown prefix' => ['client:loopline'];
        yield 'bad partner key' => ['partner:Parcel Way'];
        yield 'bad system key' => ['system:'];
        yield 'bad product' => ['product:Fluxx'];
        yield 'bad reference' => ['Fluxx:workflow:x'];
    }

    #[DataProvider('badEnds')]
    public function testBadEndsAreRefused(string $written): void
    {
        $this->expectException(\InvalidArgumentException::class);

        LinkEnd::fromString($written);
    }

    public function testTheKeyIsFromKindTo(): void
    {
        $link = new Link(LinkEnd::partner('northdock'), LinkEnd::fromString('tollbooth:source:warehouse_stock'), LinkKind::Delivers, 'tollbooth');
        $same = new Link(LinkEnd::partner('northdock'), LinkEnd::fromString('tollbooth:source:warehouse_stock'), LinkKind::Delivers, Link::HOST, 'by bucket');

        self::assertSame('partner:northdock|delivers|tollbooth:source:warehouse_stock', $link->key());
        self::assertSame($link->key(), $same->key());
    }

    public function testALinkJoinsTwoDifferentEnds(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new Link(LinkEnd::product('fluxx'), LinkEnd::product('fluxx'), LinkKind::Calls, 'fluxx');
    }

    public function testTheLastExchangeDecidesWhetherALinkIsBlocked(): void
    {
        $link = new Link(LinkEnd::fromString('signalbox:client:loopline'), LinkEnd::partner('loopline'), LinkKind::Sends, 'signalbox');
        $earlier = new \DateTimeImmutable('2026-11-30 14:00');
        $later = new \DateTimeImmutable('2026-11-30 14:05');

        self::assertFalse(new LinkActivity($link, 3)->lastFailed());
        self::assertTrue(new LinkActivity($link, 3, 1, $earlier, $later)->lastFailed());
        self::assertFalse(new LinkActivity($link, 3, 1, $later, $earlier)->lastFailed());
    }

    public function testActivityCountsAreConsistent(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        new LinkActivity(new Link(LinkEnd::partner('paynest'), LinkEnd::product('tollbooth'), LinkKind::Delivers, 'tollbooth'), 1, 2);
    }

    public function testTheAttributeCallsByDefault(): void
    {
        $attribute = new LinkAttribute('system:roastery_erp');

        self::assertSame(LinkKind::Calls, $attribute->kind);
        self::assertNull($attribute->from);
    }
}
