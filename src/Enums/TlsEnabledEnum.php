<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Indicates whether TLS was used (1). This field will only be present if TLS was used.
 *
 * Used by:
 * - TlsEnabled
 */
enum TlsEnabledEnum: int
{
    case Value1 = 1;
}
