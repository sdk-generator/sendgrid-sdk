<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\IpProvisioningRegion2;

final class AddAccountIpsResponse201 extends DTO
{
    #[Required]
    public Strings $ips;

    #[Required]
    public IpProvisioningRegion2 $region;
}
