<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class IpAccessManagement2xxResultItem extends DTO
{
    public int $created_at;

    public int $id;

    public string $ip;

    public int $updated_at;
}
