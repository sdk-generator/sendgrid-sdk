<?php
declare(strict_types=1);

namespace SendGridSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class OnBehalfOfHeaders650a29cd extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
