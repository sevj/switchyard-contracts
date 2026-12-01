<?php

declare(strict_types=1);

namespace Switchyard\Contracts\Reference;

/**
 * How a product colours a state or a figure it hands to another product: a run's status next to its link, a fact
 * about what a run caused. The receiving product draws it with the suite's tones.
 */
enum Tone: string
{
    case Neutral = 'neutral';
    case Ok = 'ok';
    case Running = 'running';
    case Warning = 'warning';
    case Bad = 'bad';

    public function rank(): int
    {
        return match ($this) {
            self::Bad => 4,
            self::Warning => 3,
            self::Running => 2,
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
