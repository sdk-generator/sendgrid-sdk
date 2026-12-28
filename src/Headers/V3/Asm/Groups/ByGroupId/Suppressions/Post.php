<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Asm\Groups\ByGroupId\Suppressions;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Post extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
