<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Link;

/**
 * What goes along a link, always from its "from" end to its "to" end.
 *
 * @experimental
 */
enum LinkKind: string
{
    /** A partner sends to a source (webhook, file, mail) or calls an API. */
    case Delivers = 'delivers';
    /** A source starts a workflow for each reception (push). */
    case Starts = 'starts';
    /** A workflow takes a source's receptions in batches (pull). */
    case Reads = 'reads';
    /** A job launches a target. */
    case Schedules = 'schedules';
    /** Code calls a client, a file channel, an API or a system. */
    case Calls = 'calls';
    /** A client or a file channel sends to a partner. */
    case Sends = 'sends';
    /** A source hands outcomes back to the sends they answer. */
    case Answers = 'answers';
    /** An alert rule watches a product's signals. */
    case Watches = 'watches';
}
