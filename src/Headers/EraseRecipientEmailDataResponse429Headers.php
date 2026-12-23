<?php
declare(strict_types=1);

namespace SendGridSDK\Headers;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class EraseRecipientEmailDataResponse429Headers extends Headers
{
    #[Wire('X-RateLimit-Limit')]
    public int $XRateLimitLimit;

    #[Wire('X-RateLimit-Reset')]
    public int $XRateLimitReset;

    #[Wire('X-RateLimit-Remaining')]
    public int $XRateLimitRemaining;

    #[Wire('X-Envoy-Ratelimited')]
    public bool $XEnvoyRatelimited;
}
