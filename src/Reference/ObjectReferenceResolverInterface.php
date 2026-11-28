<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Reference;

/**
 * Implemented by each product for its own references. A product showing a reference asks every resolver
 * and shows nothing when none knows it, for instance when the product that owns it is not installed.
 */
interface ObjectReferenceResolverInterface
{
    public function resolve(ObjectReference $reference): ?ResolvedReference;
}
