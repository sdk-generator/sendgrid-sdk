<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UpdateIpPoolIpsBody extends DTO
{
    #[Length(max: 64)]
    public string $name;
}
