<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse500Errors;

final class CreateAccountResponse500 extends DTO
{
    public CreateAccountResponse500Errors $errors;
}
