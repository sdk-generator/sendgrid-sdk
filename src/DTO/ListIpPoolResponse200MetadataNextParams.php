<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IpAddressManagementRegion1;

final class ListIpPoolResponse200MetadataNextParams extends DTO
{
    public ?string $after_key;

    public string $include_region;

    public string $ip;

    public string $limit;

    public IpAddressManagementRegion1 $region;
}
