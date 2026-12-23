<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Messages\Download\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\EmailActivityStatus2;

final class Response202 extends DTO
{
    public string $message;

    public EmailActivityStatus2 $status;
}
