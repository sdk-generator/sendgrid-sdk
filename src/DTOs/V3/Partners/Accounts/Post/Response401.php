<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse401Errors;

final class Response401 extends DTO
{
    public CreateAccountResponse401Errors $errors;
}
