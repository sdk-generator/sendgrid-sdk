<?php
declare(strict_types=1);

namespace SendGridSDK\Enums;

enum EmailValidationFileType: string
{
    case Csv = 'csv';
    case Zip = 'zip';
}
