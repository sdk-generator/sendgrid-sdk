<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\SendIps\Ips\ByIp\Get\Response200\Pools;

final class Response200 extends DTO
{
    public int $added_at;

    public string $ip;

    public bool $is_auto_warmup;

    public ?bool $is_enabled;

    public bool $is_leased;

    public bool $is_parent_assigned;

    public Pools $pools;

    public string $region;

    public ?int $updated_at;
}
