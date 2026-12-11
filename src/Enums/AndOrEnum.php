<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Used by:
 * - AndOr
 */
enum AndOrEnum: string
{
    case Empty_ = '';
    case And_ = 'and';
    case Or_ = 'or';
}
