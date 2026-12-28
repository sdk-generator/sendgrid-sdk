<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\IpAccessManagement2xx\Result;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $created_at;

    public int $id;

    public string $ip;

    public int $updated_at;
}
