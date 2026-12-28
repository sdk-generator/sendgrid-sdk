<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Post extends DTO
{
    #[Required]
    public int $count;

    public Strings $subusers;

    public bool $warmup;
}
