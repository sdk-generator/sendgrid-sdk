<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Username;

use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    public string $username;
}
