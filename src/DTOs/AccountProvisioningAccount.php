<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AccountProvisioningAccount extends DTO
{
    #[Required]
    public string $created_at;

    #[Required]
    public string $id;
}
