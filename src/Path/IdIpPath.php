<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class IdIpPath extends UriParams
{
    #[Required]
    public int $id;

    #[Required]
    public string $ip;
}
