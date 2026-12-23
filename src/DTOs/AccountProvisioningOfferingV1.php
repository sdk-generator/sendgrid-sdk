<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AccountProvisioningType;

final class AccountProvisioningOfferingV1 extends DTO
{
    #[Required]
    public string $name;

    public int $quantity;

    #[Required]
    public AccountProvisioningType $type;
}
