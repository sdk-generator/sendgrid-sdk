<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\User\Username;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Put extends Headers
{
    #[Wire('on-behalf-of')]
    public string $onBehalfOf;
}
