<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EnforcedTlsRequestResponse extends DTO
{
    public bool $require_tls;

    public bool $require_valid_cert;

    public float $version;
}
