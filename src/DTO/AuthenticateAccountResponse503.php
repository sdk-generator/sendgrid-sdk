<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse503Errors;

final class AuthenticateAccountResponse503 extends DTO
{
    public AuthenticateAccountResponse503Errors $errors;
}
