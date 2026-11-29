<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Partner;

/**
 * One line of a partner section: "Last reception · 4 min ago".
 *
 * @experimental
 */
final readonly class PartnerFact
{
    public function __construct(
        public string $label,
        public string $value,
        public ?string $url = null,
    ) {
    }
}
