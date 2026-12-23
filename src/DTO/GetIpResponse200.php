<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIpResponse200Pools;

final class GetIpResponse200 extends DTO
{
    public int $added_at;

    public string $ip;

    public bool $is_auto_warmup;

    public ?bool $is_enabled;

    public bool $is_leased;

    public bool $is_parent_assigned;

    public GetIpResponse200Pools $pools;

    public string $region;

    public ?int $updated_at;
}
