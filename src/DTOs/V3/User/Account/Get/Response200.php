<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Account\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\UserType;

final class Response200 extends DTO
{
    #[Required]
    public float $reputation;

    #[Required]
    public UserType $type;
}
