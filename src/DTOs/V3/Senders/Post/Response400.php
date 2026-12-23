<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Senders\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateSenderResponse400Errors;

final class Response400 extends DTO
{
    public CreateSenderResponse400Errors $errors;
}
