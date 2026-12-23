<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Whitelist;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpToAllowListBodyIps;

final class Post extends DTO
{
    #[Required]
    public AddIpToAllowListBodyIps $ips;
}
