<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Warmup;

use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    public string $ip;
}
