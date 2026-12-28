<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Warmup\ByIpAddress\Get\Response404\Errors;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public ?string $field;

    public string $message;
}
