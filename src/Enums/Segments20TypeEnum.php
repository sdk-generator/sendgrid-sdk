<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - McSegments20Type
 * - McSegmentsType
 */
enum Segments20TypeEnum: string
{
    case Automation = 'automation';
    case SingleSend = 'single_send';
}
