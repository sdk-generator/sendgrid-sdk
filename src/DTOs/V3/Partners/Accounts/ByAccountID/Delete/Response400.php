<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Delete;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAccountResponse400Errors;

final class Response400 extends DTO
{
    #[Required]
    public DeleteAccountResponse400Errors $errors;
}
