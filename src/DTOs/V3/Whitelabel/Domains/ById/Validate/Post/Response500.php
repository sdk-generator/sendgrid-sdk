<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\ById\Validate\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Whitelabel\Domains\ById\Validate\Post\Response500\Errors;

final class Response500 extends DTO
{
    public Errors $errors;
}
