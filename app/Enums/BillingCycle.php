<?php

namespace App\Enums;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;

enum BillingCycle: string
{
    case Weekly = 'weekly';
    case Monthly = 'monthly';
    case Quarterly = 'quarterly';
    case Yearly = 'yearly';

    public function label(): string
    {
        return match ($this) {
            self::Weekly => 'Mingguan',
            self::Monthly => 'Bulanan',
            self::Quarterly => '3 Bulanan',
            self::Yearly => 'Tahunan',
        };
    }

    public function advance(CarbonInterface $date): CarbonImmutable
    {
        $d = CarbonImmutable::instance($date);

        return match ($this) {
            self::Weekly => $d->addWeek(),
            self::Monthly => $d->addMonthNoOverflow(),
            self::Quarterly => $d->addMonthsNoOverflow(3),
            self::Yearly => $d->addYearNoOverflow(),
        };
    }

    public function monthlyFactor(): float
    {
        return match ($this) {
            self::Weekly => 52 / 12,
            self::Monthly => 1,
            self::Quarterly => 1 / 3,
            self::Yearly => 1 / 12,
        };
    }
}