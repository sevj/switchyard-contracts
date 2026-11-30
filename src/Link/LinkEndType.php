<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link;

/**
 * What one end of a link is.
 *
 * @experimental
 */
enum LinkEndType: string
{
    /** An object of a product: a source, a workflow, a client, a job, a rule. */
    case Object = 'object';
    /** A product as a whole, when a link has no finer end: a Flagman rule watches the signals of "fluxx". */
    case Product = 'product';
    /** A partner, by its key, the same in every product. */
    case Partner = 'partner';
    /** A system of the host the suite does not know: the ERP's database, a shared folder. */
    case System = 'system';
}
