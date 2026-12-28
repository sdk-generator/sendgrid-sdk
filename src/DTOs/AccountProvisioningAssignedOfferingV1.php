<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\AccountProvisioningType1;

final class AccountProvisioningAssignedOfferingV1 extends DTO
{
    public string $end_date;

    #[Required]
    public string $name;

    public int $quantity;

    public string $start_date;

    #[Required]
    public AccountProvisioningType1 $type;
}
