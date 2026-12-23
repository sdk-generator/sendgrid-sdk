<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum Accept: string
{
    case ApplicationJson = 'application/json';
    case TextCsv = 'text/csv';
}
