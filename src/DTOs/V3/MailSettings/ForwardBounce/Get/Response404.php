<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListForwardBounceResponse404Errors;

final class Response404 extends DTO
{
    public ListForwardBounceResponse404Errors $errors;
}
