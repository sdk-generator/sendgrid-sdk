<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\Get\Response200\Metadata;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Region4;

final class NextParams extends DTO
{
    public ?string $after_key;

    public string $include_region;

    public string $ip;

    public string $limit;

    public Region4 $region;
}
