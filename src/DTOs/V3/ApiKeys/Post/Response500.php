<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\ApiKeys\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateApiKeyResponse500Errors;

final class Response500 extends DTO
{
    public CreateApiKeyResponse500Errors $errors;
}
