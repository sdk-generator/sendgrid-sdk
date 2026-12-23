<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\VerifiedSenders\Resend\ById\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResendVerifiedSenderResponse500Errors;

final class Response500 extends DTO
{
    public ResendVerifiedSenderResponse500Errors $errors;
}
