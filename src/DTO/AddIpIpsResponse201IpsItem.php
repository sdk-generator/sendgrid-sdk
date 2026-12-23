<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class AddIpIpsResponse201IpsItem extends DTO
{
    #[Required]
    public string $ip;

    #[Required]
    public Strings $subusers;
}
