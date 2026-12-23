<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\State\Put;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public UpdateAccountStateResponse400Errors $errors;
}
