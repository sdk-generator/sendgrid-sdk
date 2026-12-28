<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IpProvisioningRegion1;

final class Post extends DTO
{
    #[Required, Range(min: 1, max: 10)]
    public int $count;

    #[Required]
    public IpProvisioningRegion1 $region;
}
