<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse504Errors;

final class AuthenticateAccountResponse504 extends DTO
{
    public AuthenticateAccountResponse504Errors $errors;
}
