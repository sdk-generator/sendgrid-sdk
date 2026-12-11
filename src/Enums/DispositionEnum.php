<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - Disposition
 */
enum DispositionEnum: string
{
    case Attachment = 'attachment';
    case Inline = 'inline';
}
