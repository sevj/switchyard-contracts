<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * What a product knows a unit of work caused, in a few facts, shown under it by another product: the suite's
 * activity page writes "hubspot 952 calls · 12 held" under a Fluxx run. Each product documents the tag it reads.
 *
 * factsFor() must be fast: a few indexed queries, no remote call.
 *
 * @experimental
 */
interface CausedFactsProviderInterface
{
    /**
     * The product giving the facts: "signalbox".
     */
    public function product(): string;

    /**
     * @return list<CausedFact> at most four, the worst first; empty when this product knows nothing of $work
     */
    public function factsFor(ObjectReference $work): array;
}
