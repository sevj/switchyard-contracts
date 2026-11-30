<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Failure\CategorizedFailure;
use Switchyard\Contracts\Failure\RetryLaterFailure;

final class RetryLaterFailureTest extends TestCase
{
    public function testAFailureToRetryLaterIsACategorizedOneThatIsNotBusiness(): void
    {
        $failure = new class extends \RuntimeException implements RetryLaterFailure {
            public function isBusinessFailure(): bool
            {
                return false;
            }

            public function retryAt(): \DateTimeImmutable
            {
                return new \DateTimeImmutable('2026-11-30 14:32:00');
            }

            public function reason(): string
            {
                return 'loopline quota (60/minute)';
            }
        };

        self::assertInstanceOf(CategorizedFailure::class, $failure, 'a product that reads CategorizedFailure reads it too');
        self::assertFalse($failure->isBusinessFailure());
        self::assertSame('2026-11-30 14:32', $failure->retryAt()->format('Y-m-d H:i'));
        self::assertSame('loopline quota (60/minute)', $failure->reason());
    }
}
