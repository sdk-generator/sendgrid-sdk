<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IpProvisioningRegion;

final class ListAccountIpsResponse200ResultItem extends DTO
{
    #[Required]
    public string $ip;

    #[Required]
    public IpProvisioningRegion $region;
}
