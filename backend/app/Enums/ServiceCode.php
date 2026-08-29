<?php

namespace App\Enums;

enum ServiceCode: string
{
    case ResultView = 'RESULT_VIEW';
    case ResultDetailed = 'RESULT_DETAILED';
    case SmsResult = 'SMS_RESULT';
    case ResultPdf = 'RESULT_PDF';
    case Certificate = 'CERTIFICATE';

    public function label(): string
    {
        return match ($this) {
            self::ResultView => 'Basic Result View',
            self::ResultDetailed => 'Detailed Result',
            self::SmsResult => 'SMS Result Delivery',
            self::ResultPdf => 'Result PDF Report',
            self::Certificate => 'Certificate',
        };
    }
}
