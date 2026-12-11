<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * The content type of the email part that was interacted with.
 * This is derived from the prefix of the "urlOffset" in engagement events:
 *
 * ```
 * h|o|uh -> html
 * ut|t   -> text
 * um     -> header
 * a      -> amp
 * ```
 *
 * Used by:
 * - EngagementUrlContentType
 */
enum EngagementUrlContentTypeEnum: string
{
    case Amp = 'amp';
    case Header = 'header';
    case Html = 'html';
    case Text = 'text';
}
