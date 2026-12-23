<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse502Errors;

final class CreateAccountResponse502 extends DTO
{
    public CreateAccountResponse502Errors $errors;
}
