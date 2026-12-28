<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AccountProvisioningOfferingV1Array;
use \SendGridSDK\DTOs\AccountProvisioningProfile;

final class Post extends DTO
{
    #[Required]
    public AccountProvisioningOfferingV1Array $offerings;

    public AccountProvisioningProfile $profile;
}
