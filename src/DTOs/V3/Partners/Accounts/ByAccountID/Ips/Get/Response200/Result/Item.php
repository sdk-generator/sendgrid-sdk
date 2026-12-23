<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Get\Response200\Result;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IpProvisioningRegion;

final class Item extends DTO
{
    #[Required]
    public string $ip;

    #[Required]
    public IpProvisioningRegion $region;
}
