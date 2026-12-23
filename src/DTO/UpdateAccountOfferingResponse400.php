<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse400Errors;

final class UpdateAccountOfferingResponse400 extends DTO
{
    #[Required]
    public UpdateAccountOfferingResponse400Errors $errors;
}
