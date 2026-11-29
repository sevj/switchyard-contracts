<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Partner;

/**
 * A partner key is a lower-case slug, the same in every product, so it works in URLs and in
 * ObjectReference ids: "carrier", "brevo", "acme-erp".
 *
 * @experimental
 */
final class PartnerKey
{
    public const string PATTERN = '[a-z][a-z0-9_-]*';

    public static function isValid(string $key): bool
    {
        return \strlen($key) <= 64 && 1 === preg_match('/^'.self::PATTERN.'$/', $key);
    }
}
