<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Failure;

/**
 * An exception that knows whether trying again can help. A business failure (a partner refused the
 * content sent: an invalid email address) fails the same way every time; a technical one (a timeout, a
 * partner down) may pass later. Signalbox's PartnerCallFailed implements it, and Fluxx reads it when it
 * classifies a step's error, so it stops retrying a refused call without any configuration.
 */
interface CategorizedFailure extends \Throwable
{
    public function isBusinessFailure(): bool;
}
