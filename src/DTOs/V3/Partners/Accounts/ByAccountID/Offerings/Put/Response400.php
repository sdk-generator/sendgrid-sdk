<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Put;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountOfferingResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public UpdateAccountOfferingResponse400Errors $errors;
}
