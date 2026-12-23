<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse400Errors;

final class CreateAccountResponse400 extends DTO
{
    #[Required]
    public CreateAccountResponse400Errors $errors;
}
