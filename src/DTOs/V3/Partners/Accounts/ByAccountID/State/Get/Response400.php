<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Get;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetAccountStateResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public GetAccountStateResponse400Errors $errors;
}
