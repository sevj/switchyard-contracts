<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Reference;

final readonly class ResolvedReference
{
    /**
     * @param ReferenceState|null $state the object's current state when its product knows it, shown next to the label
     */
    public function __construct(
        public ObjectReference $reference,
        public string $url,
        public string $label,
        public ?ReferenceState $state = null,
    ) {
    }
}
