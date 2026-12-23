<?php
declare(strict_types=1);

namespace SendGridSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class OnBehalfOfHeaders08248966 extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
