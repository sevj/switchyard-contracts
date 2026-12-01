<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

/**
 * @experimental
 */
final readonly class SectionColumn
{
    /**
     * @param string $label   already translated: "Calls"
     * @param bool   $numeric aligned to the right
     */
    public function __construct(
        public string $label,
        public bool $numeric = false,
    ) {
    }
}
