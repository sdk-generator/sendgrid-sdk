<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AccountProvisioningOfferingV1Array;

final class AccountProvisioningOfferingList extends DTO
{
    public AccountProvisioningOfferingV1Array $offerings;
}
