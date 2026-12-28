<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Warmup\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Ips\Warmup\Post\Response404\Errors;

final class Response404 extends DTO
{
    public Errors $errors;
}
