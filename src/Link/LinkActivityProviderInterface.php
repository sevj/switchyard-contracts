<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link;

/**
 * What a product saw going through links: the calls it recorded with their cause, the receptions of its
 * sources. Implemented by the products that see traffic.
 *
 * @experimental
 */
interface LinkActivityProviderInterface
{
    /**
     * One entry per link seen since $since. Two entries with the same link key are added up by the caller.
     *
     * @return iterable<LinkActivity>
     */
    public function activity(\DateTimeImmutable $since): iterable;
}
