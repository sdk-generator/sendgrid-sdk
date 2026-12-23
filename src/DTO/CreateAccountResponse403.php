<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse403Errors;

final class CreateAccountResponse403 extends DTO
{
    public CreateAccountResponse403Errors $errors;
}
