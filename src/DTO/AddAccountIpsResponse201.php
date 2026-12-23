<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\IpAddressManagementItems;

final class AddAccountIpsResponse201 extends DTO
{
    #[Required]
    public Strings $ips;

    #[Required]
    public IpAddressManagementItems $region;
}
