<?php
declare(strict_types=1);

namespace SendGridSDK\Headers;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Request\Headers;

final class AcceptOnBehalfOfHeaders3586f442 extends Headers
{
    #[Required]
    public string $Accept;

    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
