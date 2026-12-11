<?php

declare(strict_types=1);

namespace SendGridSDK\Enums;

/**
 * Indicates that there was a certificate error during the TLS handshake.
 *
 * Used by:
 * - CertificateError
 */
enum CertificateErrorEnum: string
{
    case Value1 = '1';
}
