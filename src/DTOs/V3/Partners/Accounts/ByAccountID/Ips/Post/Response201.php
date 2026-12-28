<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Ips\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Enums\IpProvisioningRegion2;

final class Response201 extends DTO
{
    #[Required]
    public Strings $ips;

    #[Required]
    public IpProvisioningRegion2 $region;
}
