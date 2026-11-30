<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link;

/**
 * The links a product knows from its configuration and from its building blocks, without running anything.
 * Called when the suite draws its map or checks its links; it must not call partners or read traffic.
 *
 * @experimental
 */
interface LinkProviderInterface
{
    /**
     * @return iterable<Link>
     */
    public function links(): iterable;
}
