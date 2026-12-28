<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Recipients\Erasejob\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response429 extends Headers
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
