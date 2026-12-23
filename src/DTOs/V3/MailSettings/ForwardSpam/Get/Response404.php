<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardSpamResponse404Errors;

final class Response404 extends DTO
{
    public ListForwardSpamResponse404Errors $errors;
}
