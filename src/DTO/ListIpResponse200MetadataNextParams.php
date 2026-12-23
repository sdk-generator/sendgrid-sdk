<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IpAddressManagementRegion1;

final class ListIpResponse200MetadataNextParams extends DTO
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
