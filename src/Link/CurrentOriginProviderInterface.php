<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link;

/**
 * Implemented next to Correlation\CurrentCauseProviderInterface by a product whose causes belong to a declared end:
 * Fluxx's step "fluxx:step:{run}/{step}" belongs to "fluxx:workflow:{code}", Headway's execution to its job. A
 * product recording causes asks the provider that gave the cause, and counts what it recorded on that end without
 * one row per run, and without reading another product's ids.
 *
 * A provider that does not implement it leaves the cause to be resolved later, one by one.
 *
 * @experimental like the other Link contracts
 */
interface CurrentOriginProviderInterface
{
    /**
     * The declared end the current cause belongs to ("fluxx:workflow:newsletter_export"), null when there is no
     * current cause or it belongs to none.
     */
    public function currentOrigin(): ?LinkEnd;
}
