<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools;

use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Post extends DTO
{
    #[Items(max: 100)]
    public Strings $ips;

    #[Required]
    public string $name;
}
