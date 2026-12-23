<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Offerings\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountOfferingResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public ListAccountOfferingResponse400Errors $errors;
}
