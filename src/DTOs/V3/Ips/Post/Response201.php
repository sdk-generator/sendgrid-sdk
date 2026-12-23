<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpIpsResponse201Ips;

final class Response201 extends DTO
{
    #[Required]
    public AddIpIpsResponse201Ips $ips;

    #[Required]
    public int $remaining_ips;

    #[Required]
    public bool $warmup;
}
