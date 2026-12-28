<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AccountProvisioningAssignedOfferingV1Array;

final class AccountProvisioningAssignedOfferingList extends DTO
{
    public AccountProvisioningAssignedOfferingV1Array $offerings;
}
