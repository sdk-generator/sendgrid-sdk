<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum Accept1: string
{
    case ApplicationJson = 'application/json';
    case TextCsv = 'text/csv';
}
