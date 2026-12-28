<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Clients\ByClientType;

use \SDKRuntime\Request\UriParams;
use \SendGridSDK\Enums\ClientType;

final class Stats extends UriParams
{
    public ClientType $client_type;
}
