<?php
declare(strict_types=1);

namespace SendGridSDK\Headers\V3\Recipients\Erasejob\Post;

use \SDKRuntime\Attributes\Wire;
use \SDKRuntime\Request\Headers;

final class Response400 extends Headers
{
    #[Wire('X-RateLimit-Limit')]
    public int $XRateLimitLimit;

    #[Wire('X-RateLimit-Reset')]
    public int $XRateLimitReset;

    #[Wire('X-RateLimit-Remaining')]
    public int $XRateLimitRemaining;
}
