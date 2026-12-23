<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetIpResponse200PoolsItem extends DTO
{
    public string $id;

    public string $name;
}
