<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Asm\Suppressions\GlobalModel\ByEmail;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
