<?php declare(strict_types=1);

namespace Hval\Nexi\Enum;

enum PaymentMethodType: string
{
    case Cards = 'CARDS';
    case Apm = 'APM';
}
