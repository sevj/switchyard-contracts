<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Failure;

/**
 * A failure that will pass after a known time: a quota reached, a partner that asked to come back later
 * (Retry-After). Trying again before retryAt() fails the same way, so it is neither a business failure nor a
 * failure to retry at once. Signalbox throws one when a client's limit, or the partner, holds a call; Fluxx
 * then waits until retryAt() without counting a retry.
 *
 * @experimental
 */
interface RetryLaterFailure extends CategorizedFailure
{
    /**
     * When trying again can pass.
     */
    public function retryAt(): \DateTimeImmutable;

    /**
     * Why it waits, already worded for people: "loopline quota (60/minute)".
     */
    public function reason(): string;
}
