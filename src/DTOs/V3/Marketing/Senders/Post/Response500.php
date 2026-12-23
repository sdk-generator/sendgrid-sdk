<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Senders\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateSenderMcSendersResponse500Errors;

final class Response500 extends DTO
{
    public CreateSenderMcSendersResponse500Errors $errors;
}
