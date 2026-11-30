<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Inbound;

use Switchyard\Contracts\Reference\ObjectReference;

/**
 * The receptions of an inbound product (Tollbooth) that another product (a Fluxx step) reads in batches
 * instead of having them pushed one by one. Only the sources marked for pull are offered.
 *
 * A consumer is the work that reads them, a workflow run for instance. It claims receptions for a lease,
 * reads their content, fails the ones it cannot use as it goes, and finishes once: everything it still
 * holds is then handled or failed. A run cancelled releases them untouched. A lease that runs out without
 * finish() or release() gives the receptions back, so a crashed consumer never keeps them.
 *
 * @experimental
 */
interface ReceptionFeedInterface
{
    /**
     * The pull sources this product offers.
     *
     * @return list<FeedSource>
     */
    public function sources(): array;

    /**
     * Takes up to $limit receptions waiting on $source, oldest first, for $consumer until $leaseUntil. Taken
     * receptions are offered to no one else until they are finished, failed or released, or the lease ends.
     * Throws \InvalidArgumentException for an unknown source or one not marked for pull, or a limit below 1.
     *
     * @return list<FeedItem>
     */
    public function claim(string $source, ObjectReference $consumer, int $limit, \DateTimeImmutable $leaseUntil): array;

    /**
     * Moves the lease of every reception $consumer holds to $leaseUntil, for a run that takes longer than
     * planned. Returns how many it holds.
     */
    public function renew(ObjectReference $consumer, \DateTimeImmutable $leaseUntil): int;

    /**
     * The content of a reception $consumer holds, as a stream: files can be large. The caller closes it.
     * Throws \InvalidArgumentException when $consumer does not hold it, \RuntimeException when the content
     * is gone (retention).
     *
     * @return resource
     */
    public function open(ObjectReference $consumer, string $receptionId);

    /**
     * One reception $consumer holds failed (unreadable, refused by the workflow): it is failed now, with
     * $reason, and can be replayed from the inbound product. Does nothing for a reception it does not hold.
     */
    public function fail(ObjectReference $consumer, string $receptionId, string $reason): void;

    /**
     * $consumer is done: every reception it still holds is handled ($succeeded) or failed with $reason.
     * Called once, at the end of the work; the receptions failed one by one stay failed.
     */
    public function finish(ObjectReference $consumer, bool $succeeded, ?string $reason = null): void;

    /**
     * $consumer gives back the receptions it holds untouched (its run was cancelled): they wait again.
     */
    public function release(ObjectReference $consumer): void;
}
