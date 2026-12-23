<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Subusers\Get\Response200\Metadata;

use \SDKRuntime\Models\DTO;

final class NextParams extends DTO
{
    public ?string $after_key;

    public string $limit;
}
