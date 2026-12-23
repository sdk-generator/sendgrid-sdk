<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse403Errors;

final class Response403 extends DTO
{
    public ListForwardSpamResponse403Errors $errors;
}
