<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class RemoveAccountIpsBody extends DTO
{
    #[Required, Items(min: 1, max: 10)]
    public Strings $ips;
}
