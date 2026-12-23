<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SetUpReverseDnsBody extends DTO
{
    #[Required]
    public string $domain;

    #[Required]
    public string $ip;

    public string $subdomain;
}
