<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\Get\Response200\Result;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpResponse200ResultItemPools;
use \SendGridSDK\Enums\IpAddressManagementRegion;

final class Item extends DTO
{
    public int $added_at;

    public string $ip;

    public bool $is_auto_warmup;

    public ?bool $is_enabled;

    public bool $is_leased;

    public ?bool $is_parent_assigned;

    public ListIpResponse200ResultItemPools $pools;

    public IpAddressManagementRegion $region;

    public ?int $updated_at;
}
