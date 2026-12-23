<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public bool $is_auto_warmup;

    public bool $is_enabled;

    public bool $is_parent_assigned;
}
