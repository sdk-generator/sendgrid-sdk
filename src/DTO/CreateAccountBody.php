<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountBodyOfferings;

final class CreateAccountBody extends DTO
{
    #[Required]
    public CreateAccountBodyOfferings $offerings;

    public AccountProvisioningProfile $profile;
}
