<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Post\Response201\Ips;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Item extends DTO
{
    #[Required]
    public string $ip;

    #[Required]
    public Strings $subusers;
}
