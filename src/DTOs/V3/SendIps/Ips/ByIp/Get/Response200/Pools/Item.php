<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Get\Response200\Pools;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $id;

    public string $name;
}
