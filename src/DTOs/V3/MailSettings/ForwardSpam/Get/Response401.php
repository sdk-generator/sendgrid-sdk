<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse401Errors;

final class Response401 extends DTO
{
    public ListForwardSpamResponse401Errors $errors;
}
