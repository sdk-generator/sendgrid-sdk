<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Ips\Get\Response200\Metadata;

use \SDKRuntime\Models\DTO;

final class NextParams extends DTO
{
    public ?string $after_key;

    public string $include_region;

    public string $limit;
}
