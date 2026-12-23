<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Put;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $id;

    public string $name;
}
