<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse404Errors;

final class AuthenticateAccountResponse404 extends DTO
{
    public AuthenticateAccountResponse404Errors $errors;
}
