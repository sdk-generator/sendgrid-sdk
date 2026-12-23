<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse500Errors;

final class Response500 extends DTO
{
    public ListForwardBounceResponse500Errors $errors;
}
