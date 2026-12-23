<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccountResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public ListAccountResponse400Errors $errors;
}
