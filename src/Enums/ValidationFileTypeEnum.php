<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - EmailValidationFileType
 */
enum ValidationFileTypeEnum: string
{
    case Csv = 'csv';
    case Zip = 'zip';
}
