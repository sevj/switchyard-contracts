<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link;

use Switchyard\Contracts\Partner\PartnerKey;
use Switchyard\Contracts\Reference\ObjectReference;

/**
 * One end of a link, written as a string everywhere it is declared or shown:
 *
 *  - an object of a product, its reference: "tollbooth:source:warehouse_stock", "signalbox:client:loopline";
 *  - a product as a whole: "product:fluxx";
 *  - a partner: "partner:parcelway";
 *  - a system of the host: "system:roastery_erp".
 *
 * @experimental
 */
final readonly class LinkEnd implements \Stringable
{
    private function __construct(
        public LinkEndType $type,
        /** The partner, system or product key; the reference as a string for an object. */
        public string $key,
        public ?ObjectReference $reference = null,
    ) {
    }

    public static function object(ObjectReference $reference): self
    {
        return new self(LinkEndType::Object, (string) $reference, $reference);
    }

    public static function product(string $product): self
    {
        if (1 !== preg_match('/^[a-z][a-z0-9_]*$/', $product)) {
            throw new \InvalidArgumentException(\sprintf('A product is one lower-case word, "%s" given.', $product));
        }

        return new self(LinkEndType::Product, $product);
    }

    public static function partner(string $partnerKey): self
    {
        if (!PartnerKey::isValid($partnerKey)) {
            throw new \InvalidArgumentException(\sprintf('"%s" is not a partner key: a lower-case slug is expected.', $partnerKey));
        }

        return new self(LinkEndType::Partner, $partnerKey);
    }

    /**
     * A system of the host: its key is declared by the host (switchyard.systems), under the same rules as a
     * partner key.
     */
    public static function system(string $systemKey): self
    {
        if (!PartnerKey::isValid($systemKey)) {
            throw new \InvalidArgumentException(\sprintf('"%s" is not a system key: a lower-case slug is expected.', $systemKey));
        }

        return new self(LinkEndType::System, $systemKey);
    }

    /**
     * Reads an end as written in a declaration: "partner:x", "system:x", "product:x", or an object reference
     * "product:type:id".
     */
    public static function fromString(string $end): self
    {
        $parts = explode(':', $end, 3);

        return match (true) {
            2 === \count($parts) && 'partner' === $parts[0] => self::partner($parts[1]),
            2 === \count($parts) && 'system' === $parts[0] => self::system($parts[1]),
            2 === \count($parts) && 'product' === $parts[0] => self::product($parts[1]),
            3 === \count($parts) => self::object(ObjectReference::fromString($end)),
            default => throw new \InvalidArgumentException(\sprintf('"%s" is not a link end: expected "partner:key", "system:key", "product:name" or "product:type:id".', $end)),
        };
    }

    /**
     * The product this end belongs to (the station it is drawn in), or null for a partner or a system.
     */
    public function owner(): ?string
    {
        return match ($this->type) {
            LinkEndType::Object => $this->reference?->product,
            LinkEndType::Product => $this->key,
            LinkEndType::Partner, LinkEndType::System => null,
        };
    }

    public function equals(self $other): bool
    {
        return (string) $this === (string) $other;
    }

    public function __toString(): string
    {
        return LinkEndType::Object === $this->type ? $this->key : $this->type->value.':'.$this->key;
    }
}
