<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Digest;

/**
 * The period a digest sums up: from included, to excluded. $timezone is the digest's, for the times a section
 * writes ("since 07:00").
 *
 * @experimental Until the digests ship, these contracts may change in a minor version.
 */
final readonly class DigestPeriod
{
    public function __construct(
        public \DateTimeImmutable $from,
        public \DateTimeImmutable $to,
        public string $timezone = 'UTC',
    ) {
        if ($from >= $to) {
            throw new \InvalidArgumentException(\sprintf('A digest period ends after it starts, %s → %s given.', $from->format(\DATE_ATOM), $to->format(\DATE_ATOM)));
        }
        try {
            new \DateTimeZone($timezone);
        } catch (\Exception) {
            throw new \InvalidArgumentException(\sprintf('"%s" is not a timezone.', $timezone));
        }
    }

    public function contains(\DateTimeInterface $moment): bool
    {
        return $moment >= $this->from && $moment < $this->to;
    }
}
