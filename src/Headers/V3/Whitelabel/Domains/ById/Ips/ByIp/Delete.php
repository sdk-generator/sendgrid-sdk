<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Whitelabel\Domains\ById\Ips\ByIp;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Delete extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
