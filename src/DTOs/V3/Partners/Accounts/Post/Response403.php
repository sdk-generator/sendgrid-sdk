<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Partners\Accounts\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateAccountResponse403Errors;

final class Response403 extends DTO
{
    public CreateAccountResponse403Errors $errors;
}
