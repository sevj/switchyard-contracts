<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Partner;

/**
 * @experimental
 */
enum PartnerTone: string
{
    case Ok = 'ok';
    case Warning = 'warning';
    case Critical = 'critical';
    case Neutral = 'neutral';

    public function rank(): int
    {
        return match ($this) {
            self::Critical => 3,
            self::Warning => 2,
            self::Ok => 1,
            self::Neutral => 0,
        };
    }

    /**
     * @param iterable<self> $tones
     */
    public static function worst(iterable $tones): self
    {
        $worst = self::Neutral;
        foreach ($tones as $tone) {
            if ($tone->rank() > $worst->rank()) {
                $worst = $tone;
            }
        }

        return $worst;
    }
}
