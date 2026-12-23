<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\UserType;

final class ListAccountUserResponse200 extends DTO
{
    #[Required]
    public float $reputation;

    #[Required]
    public UserType $type;
}
