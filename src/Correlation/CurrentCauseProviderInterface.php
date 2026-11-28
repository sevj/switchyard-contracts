<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * Tells what is causing work in this process right now, so a product that starts something records its
 * cause without the host passing it along: Tollbooth answers with the API call being served, and a
 * workflow the endpoint starts in Fluxx is then linked to that call.
 *
 * A product starting work asks every provider and keeps the first answer; null means "not me".
 */
interface CurrentCauseProviderInterface
{
    public function currentCause(): ?ObjectReference;
}
