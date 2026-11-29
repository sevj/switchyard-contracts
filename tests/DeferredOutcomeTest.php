<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Outcome\DeferredOutcome;
use Switchyard\Contracts\Outcome\OutcomeKind;
use Switchyard\Contracts\Outcome\OutcomeStatus;
use Switchyard\Contracts\Reference\ObjectReference;

final class DeferredOutcomeTest extends TestCase
{
    #[Test]
    public function anAckLineBecomesAnOutcomeOfTheDroppedFile(): void
    {
        $outcome = new DeferredOutcome('carrier', 'orders-20261129-0109.csv', OutcomeStatus::Failed, permanent: true, reason: 'unknown sku', evidence: new ObjectReference('tollbooth', 'reception', '01je'), kind: OutcomeKind::File, item: '48213');

        self::assertTrue($outcome->permanent);
        self::assertSame('48213', $outcome->item);
        self::assertTrue($outcome->status->isFinal());
        self::assertFalse(OutcomeStatus::Progress->isFinal());
    }

    #[Test]
    public function theKeyTellsApartTheLinesOfOneReceptionButNotItsReplay(): void
    {
        $evidence = new ObjectReference('tollbooth', 'reception', '01je');
        $line = static fn (string $item, OutcomeStatus $status = OutcomeStatus::Succeeded): DeferredOutcome => new DeferredOutcome('carrier', 'orders.csv', $status, evidence: $evidence, kind: OutcomeKind::File, item: $item);

        self::assertSame($line('1')->key(), $line('1')->key());
        self::assertNotSame($line('1')->key(), $line('2')->key());
        self::assertNotSame($line('1')->key(), $line('1', OutcomeStatus::Failed)->key());
        self::assertNotSame(
            new DeferredOutcome('brevo', 'abc@mail', OutcomeStatus::Failed, recipient: 'a@example.com')->key(),
            new DeferredOutcome('brevo', 'abc@mail', OutcomeStatus::Failed, recipient: 'b@example.com')->key(),
        );
    }

    #[Test]
    public function onlyAFailureCanBePermanent(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new DeferredOutcome('carrier', 'orders.csv', OutcomeStatus::Succeeded, permanent: true);
    }

    #[Test]
    public function thePartnerIsAKeyAndTheReferenceIsNotEmpty(): void
    {
        foreach ([['Carrier', 'orders.csv'], ['carrier', ' ']] as [$partner, $reference]) {
            try {
                new DeferredOutcome($partner, $reference, OutcomeStatus::Succeeded);
                self::fail($partner.' / '.$reference);
            } catch (\InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
