<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Ips;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required]
    public string $domain;

    #[Required]
    public string $ip;

    public string $subdomain;
}
