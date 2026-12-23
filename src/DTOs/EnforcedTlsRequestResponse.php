<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"version":{"allOf":[{"enum":[1.1,1.2,1.3]}]}}}')]
final class EnforcedTlsRequestResponse extends DTO
{
    public bool $require_tls;

    public bool $require_valid_cert;

    public float $version;
}
