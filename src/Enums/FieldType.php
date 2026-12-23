<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum FieldType: string
{
    case Date = 'Date';
    case Number = 'Number';
    case Text = 'Text';
}
