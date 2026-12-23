<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IpPoolNamePath extends UriParams
{
    #[Required]
    public string $ip;

    #[Required]
    public string $pool_name;
}
