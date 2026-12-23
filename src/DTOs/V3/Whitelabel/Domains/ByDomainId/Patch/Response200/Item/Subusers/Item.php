<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ByDomainId\Patch\Response200\Item\Subusers;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public int $user_id;

    public string $username;
}
