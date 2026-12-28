<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public bool $custom_spf;

    public bool $default;
}
