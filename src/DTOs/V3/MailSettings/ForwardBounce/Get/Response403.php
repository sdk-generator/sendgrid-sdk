<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse403Errors;

final class Response403 extends DTO
{
    public ListForwardBounceResponse403Errors $errors;
}
