<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingBodyOfferings;

final class UpdateAccountOfferingBody extends DTO
{
    #[Required]
    public UpdateAccountOfferingBodyOfferings $offerings;
}
