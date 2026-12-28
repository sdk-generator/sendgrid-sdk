<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Suppression\Bounces\Classifications;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;
use \SendGridSDK\Enums\Accept;

final class Get extends Headers
{
    #[Required]
    public Accept $Accept;

    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
