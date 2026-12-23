<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Sso\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse500Errors;

final class Response500 extends DTO
{
    public AuthenticateAccountResponse500Errors $errors;
}
