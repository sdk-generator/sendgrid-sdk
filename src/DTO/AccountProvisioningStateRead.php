<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\State;

final class AccountProvisioningStateRead extends DTO
{
    #[Required]
    public State $state;
}
