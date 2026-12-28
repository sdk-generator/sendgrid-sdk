<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AccountProvisioningAccountId extends DTO
{
    #[Required]
    public string $account_id;
}
