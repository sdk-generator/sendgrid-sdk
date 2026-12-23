<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse500Errors;

final class Response500 extends DTO
{
    public ListForwardSpamResponse500Errors $errors;
}
