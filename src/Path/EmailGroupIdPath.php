<?php
declare(strict_types=1);

namespace SendGridSDK\Path;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\UriParams;

final class EmailGroupIdPath extends UriParams
{
    #[Required]
    public string $email;

    #[Required]
    public string $group_id;
}
