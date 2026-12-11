<?php

declare(strict_types=1);

namespace SendGridSDK\Enums\Type;

/**
 * Used by:
 * - FieldType
 * - FieldType1
 * - FieldType2
 */
enum FieldEnum: string
{
    case Date = 'Date';
    case Number = 'Number';
    case Text = 'Text';
}
