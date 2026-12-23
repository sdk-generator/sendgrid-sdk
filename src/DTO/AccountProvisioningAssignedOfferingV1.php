<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AccountProvisioningType;

final class AccountProvisioningAssignedOfferingV1 extends DTO
{
    public string $end_date;

    #[Required]
    public string $name;

    public int $quantity;

    public string $start_date;

    #[Required]
    public AccountProvisioningType $type;
}
