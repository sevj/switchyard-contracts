<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Inbound;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * One claimed reception. It carries no content: {@see ReceptionFeedInterface::open()} streams it, so a
 * batch of large files does not sit in memory.
 *
 * @experimental
 */
final readonly class FeedItem
{
    /**
     * @param string                $id         the reception id, what open() and fail() take
     * @param string|null           $externalId the partner's own id: an event id, a Message-ID
     * @param int|null              $size       bytes, when known
     * @param array<string, string> $metadata   what came with it: "name" (file or attachment), "path", "from", "subject"…
     * @param ObjectReference       $reference  the reception in its product, for correlation: tollbooth:reception:<id>
     */
    public function __construct(
        public string $id,
        public string $source,
        public \DateTimeImmutable $receivedAt,
        public ObjectReference $reference,
        public ?string $externalId = null,
        public ?string $contentType = null,
        public ?int $size = null,
        public array $metadata = [],
    ) {
        if ('' === trim($id)) {
            throw new \InvalidArgumentException('A feed item needs the id of its reception.');
        }
        if (null !== $size && $size < 0) {
            throw new \InvalidArgumentException('A feed item cannot have a negative size.');
        }
    }
}
