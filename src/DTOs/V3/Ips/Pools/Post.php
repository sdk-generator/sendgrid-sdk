<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Pools;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Post extends DTO
{
    #[Required, Length(max: 64)]
    public string $name;
}
