<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse502Errors;

final class AuthenticateAccountResponse502 extends DTO
{
    public AuthenticateAccountResponse502Errors $errors;
}
