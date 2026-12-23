<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\ResendVerification\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResetSenderVerificationResponse400Errors;

final class Response400 extends DTO
{
    public ResetSenderVerificationResponse400Errors $errors;
}
