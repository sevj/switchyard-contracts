<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Reference;

final readonly class ResolvedReference
{
    public function __construct(
        public ObjectReference $reference,
        public string $url,
        public string $label,
    ) {
    }
}
