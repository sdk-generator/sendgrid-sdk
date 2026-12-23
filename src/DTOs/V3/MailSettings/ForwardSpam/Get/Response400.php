<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse400Errors;

final class Response400 extends DTO
{
    public ListForwardSpamResponse400Errors $errors;
}
