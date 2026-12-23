<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AccountProvisioningAssignedOfferingListOfferings;

final class AccountProvisioningAssignedOfferingList extends DTO
{
    public AccountProvisioningAssignedOfferingListOfferings $offerings;
}
