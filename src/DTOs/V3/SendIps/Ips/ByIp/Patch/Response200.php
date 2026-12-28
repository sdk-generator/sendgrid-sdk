<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Patch;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $ip;

    public bool $is_auto_warmup;

    public bool $is_enabled;

    public bool $is_parent_assigned;
}
