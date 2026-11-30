<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link;

/**
 * What went through one link since a moment, as a product saw it. The link is built from what was recorded
 * (the cause of a call, the source of a reception), so it may match no declared link: that is undeclared
 * traffic.
 *
 * @experimental
 */
final readonly class LinkActivity
{
    public function __construct(
        public Link $link,
        public int $count,
        public int $failed = 0,
        public ?\DateTimeImmutable $lastAt = null,
        public ?\DateTimeImmutable $lastFailedAt = null,
    ) {
        if ($count < 0 || $failed < 0 || $failed > $count) {
            throw new \InvalidArgumentException(\sprintf('Activity counts are 0 <= failed <= count, %d of %d given.', $failed, $count));
        }
    }

    /**
     * Whether the last exchange seen failed: the link is blocked until one goes through.
     */
    public function lastFailed(): bool
    {
        return null !== $this->lastFailedAt && (null === $this->lastAt || $this->lastFailedAt >= $this->lastAt);
    }
}
