<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\IpAddressManagementItems;

final class AddAccountIpsBody extends DTO
{
    #[Required, Range(min: 1, max: 10)]
    public int $count;

    #[Required]
    public IpAddressManagementItems $region;
}
