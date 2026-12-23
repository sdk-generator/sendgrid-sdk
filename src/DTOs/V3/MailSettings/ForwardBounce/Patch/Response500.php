<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse500Errors;

final class Response500 extends DTO
{
    public UpdateForwardBounceResponse500Errors $errors;
}
