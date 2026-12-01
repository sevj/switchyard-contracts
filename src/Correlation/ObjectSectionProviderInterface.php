<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * One product's part of another product's object page: Signalbox's "Partner calls" on a Fluxx run. The page
 * draws the section with the suite's components, so it looks the same whichever product gives it. Each product
 * documents the tag it reads.
 *
 * section() must be fast: a few indexed queries, no remote call.
 *
 * @experimental
 */
interface ObjectSectionProviderInterface
{
    /**
     * The product giving the section: "signalbox".
     */
    public function product(): string;

    /**
     * What this product knows about $object, or null when it knows nothing of it.
     */
    public function section(ObjectReference $object): ?ObjectSection;
}
