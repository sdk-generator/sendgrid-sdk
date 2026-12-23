<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips;

use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\IpAddressManagementRegion3;

final class Post extends DTO
{
    public bool $include_region;

    #[Required]
    public bool $is_auto_warmup;

    #[Required]
    public bool $is_parent_assigned;

    public IpAddressManagementRegion3 $region;

    #[Items(max: 100)]
    public Strings $subusers;
}
