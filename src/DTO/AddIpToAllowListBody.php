<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpToAllowListBodyIps;

final class AddIpToAllowListBody extends DTO
{
    #[Required]
    public AddIpToAllowListBodyIps $ips;
}
