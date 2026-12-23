<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\ByAccountID\Sso\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AuthenticateAccountResponse401Errors;

final class Response401 extends DTO
{
    public AuthenticateAccountResponse401Errors $errors;
}
