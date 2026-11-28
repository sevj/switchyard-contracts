<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Correlation;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * Lists what a product started because of another product's object, so that object's page can link to
 * them: the Fluxx runs an API call started, shown on the call in Tollbooth.
 */
interface CausedObjectsProviderInterface
{
    /**
     * @return list<ObjectReference> the objects this product started because of $cause, most recent first
     */
    public function causedBy(ObjectReference $cause, int $limit = 20): array;
}
