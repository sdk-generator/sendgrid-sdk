<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - LmcContactdbFileType
 * - McContactsFileType
 */
enum FileTypeEnum: string
{
    case Csv = 'csv';
    case Json = 'json';
}
