<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Partner;

/**
 * Something about a partner that needs attention, already translated.
 *
 * @experimental
 */
final readonly class PartnerIssue
{
    /**
     * @param \DateTimeImmutable|null $since when it started, shown as "since 21:40" or "3 h"
     */
    public function __construct(
        public string $message,
        public PartnerTone $tone = PartnerTone::Warning,
        public ?string $url = null,
        public ?\DateTimeImmutable $since = null,
    ) {
    }
}
