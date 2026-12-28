<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\BySenderId\ResendVerification\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Senders\BySenderId\ResendVerification\Post\Response404\Errors;

final class Response404 extends DTO
{
    public Errors $errors;
}
