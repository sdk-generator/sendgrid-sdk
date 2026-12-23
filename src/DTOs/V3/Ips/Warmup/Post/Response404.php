<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Warmup\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\WarmUpIpResponse404Errors;

final class Response404 extends DTO
{
    public WarmUpIpResponse404Errors $errors;
}
