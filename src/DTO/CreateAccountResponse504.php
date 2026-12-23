<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse504Errors;

final class CreateAccountResponse504 extends DTO
{
    public CreateAccountResponse504Errors $errors;
}
