<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingBodyOfferings;

final class Put extends DTO
{
    #[Required]
    public UpdateAccountOfferingBodyOfferings $offerings;
}
