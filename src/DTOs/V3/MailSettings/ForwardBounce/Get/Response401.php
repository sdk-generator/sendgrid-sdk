<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse401Errors;

final class Response401 extends DTO
{
    public ListForwardBounceResponse401Errors $errors;
}
