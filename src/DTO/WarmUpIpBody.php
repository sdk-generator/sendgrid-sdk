<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class WarmUpIpBody extends DTO
{
    public string $ip;
}
