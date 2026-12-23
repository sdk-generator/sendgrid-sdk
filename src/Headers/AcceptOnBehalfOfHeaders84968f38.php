<?php
declare(strict_types=1);

namespace SendGridSDK\Headers;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;
use \SendGridSDK\Enums\Accept;

final class AcceptOnBehalfOfHeaders84968f38 extends Headers
{
    #[Required]
    public Accept $Accept;

    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
