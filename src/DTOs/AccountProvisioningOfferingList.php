<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AccountProvisioningOfferingListOfferings;

final class AccountProvisioningOfferingList extends DTO
{
    public AccountProvisioningOfferingListOfferings $offerings;
}
