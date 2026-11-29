<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Tests;

use PHPUnit\Framework\TestCase;
use Switchyard\Contracts\Partner\PartnerKey;
use Switchyard\Contracts\Partner\PartnerTone;

final class PartnerTest extends TestCase
{
    public function testPartnerKeysAreLowerCaseSlugs(): void
    {
        foreach (['carrier', 'acme-erp', 'brevo_eu', 'a1'] as $key) {
            self::assertTrue(PartnerKey::isValid($key), $key);
        }
        foreach (['', 'Carrier', '1carrier', 'acme erp', 'crm:eu', str_repeat('a', 65)] as $key) {
            self::assertFalse(PartnerKey::isValid($key), $key);
        }
    }

    public function testTheWorstToneWins(): void
    {
        self::assertSame(PartnerTone::Critical, PartnerTone::worst([PartnerTone::Ok, PartnerTone::Critical, PartnerTone::Warning]));
        self::assertSame(PartnerTone::Ok, PartnerTone::worst([PartnerTone::Neutral, PartnerTone::Ok]));
        self::assertSame(PartnerTone::Neutral, PartnerTone::worst([]));
    }
}
