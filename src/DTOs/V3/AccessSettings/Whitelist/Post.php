<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Whitelist;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\AccessSettings\Whitelist\Post\Ips;

final class Post extends DTO
{
    #[Required]
    public Ips $ips;
}
