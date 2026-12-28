<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum McContactsFileType: string
{
    case Csv = 'csv';
    case Json = 'json';
}
