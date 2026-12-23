<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class AddIpToIpPoolResponse201 extends DTO
{
    #[Required]
    public string $ip;

    #[Required]
    public Strings $pools;

    #[Required]
    public int $start_date;

    #[Required]
    public bool $warmup;
}
