<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\ResendVerification\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ResetSenderVerificationResponse404Errors;

final class Response404 extends DTO
{
    public ResetSenderVerificationResponse404Errors $errors;
}
