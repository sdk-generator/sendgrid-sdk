<?php
declare(strict_types=1);

namespace SendGridSDK\Path\V3\Asm\Groups\ByGroupId\Suppressions;

use \SDKRuntime\Request\UriParams;

final class ByEmail extends UriParams
{
    public string $email;

    public string $group_id;
}
