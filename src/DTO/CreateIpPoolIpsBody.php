<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateIpPoolIpsBody extends DTO
{
    #[Required, Length(max: 64)]
    public string $name;
}
