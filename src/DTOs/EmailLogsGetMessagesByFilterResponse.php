<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EmailLogsGetMessagesByFilterResponseMessages;

final class EmailLogsGetMessagesByFilterResponse extends DTO
{
    #[Required]
    public EmailLogsGetMessagesByFilterResponseMessages $messages;
}
