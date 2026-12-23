<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateVerifiedSenderResponse500Errors;

final class Response500 extends DTO
{
    public CreateVerifiedSenderResponse500Errors $errors;
}
