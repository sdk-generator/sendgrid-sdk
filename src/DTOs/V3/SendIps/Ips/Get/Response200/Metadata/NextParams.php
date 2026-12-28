<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\Get\Response200\Metadata;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IpAddressManagementRegion1;

final class NextParams extends DTO
{
    public ?string $after_key;

    public ?string $before_key;

    public string $end_added_at;

    public string $include_region;

    public string $ip;

    public bool $is_enabled;

    public bool $is_leased;

    public bool $is_parent_assigned;

    public string $limit;

    public string $pool;

    public IpAddressManagementRegion1 $region;

    public string $start_added_at;
}
