<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse500Errors;

final class Response500 extends DTO
{
    public CreateAccountResponse500Errors $errors;
}
