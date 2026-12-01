<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * Implemented next to CurrentCauseProviderInterface by a product whose causes are part of a larger unit of work:
 * Fluxx's step is part of its run. A product recording a cause asks the provider that gave it, so the cause and
 * its unit of work always agree, and groups what it recorded by unit of work without reading another product's
 * ids.
 *
 * A provider that does not implement it has a unit of work equal to its cause.
 */
interface CurrentWorkProviderInterface
{
    /**
     * The unit of work the current cause belongs to ("fluxx:run:412"), null when there is no current cause.
     */
    public function currentWork(): ?ObjectReference;
}
