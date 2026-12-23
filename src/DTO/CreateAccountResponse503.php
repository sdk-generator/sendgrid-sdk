<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse503Errors;

final class CreateAccountResponse503 extends DTO
{
    public CreateAccountResponse503Errors $errors;
}
