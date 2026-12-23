<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;
use \SendGridSDK\Enums\ClientType;

final class ClientTypePath extends UriParams
{
    #[Required]
    public ClientType $client_type;
}
