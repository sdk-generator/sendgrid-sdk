<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse400Errors;

final class Response400 extends DTO
{
    public ListForwardBounceResponse400Errors $errors;
}
