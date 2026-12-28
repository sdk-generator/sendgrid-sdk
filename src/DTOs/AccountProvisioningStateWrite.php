<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\State1;

final class AccountProvisioningStateWrite extends DTO
{
    #[Required]
    public State1 $state;
}
