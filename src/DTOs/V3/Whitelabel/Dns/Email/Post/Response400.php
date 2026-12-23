<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Dns\Email\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\V3\Whitelabel\Dns\Email\Post\Response400\Errors;

final class Response400 extends DTO
{
    public Errors $errors;
}
