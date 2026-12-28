<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Suppression\Bounces;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class Get extends Headers
{
    #[Required]
    public string $Accept;

    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
