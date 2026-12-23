<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse403Errors;

final class Response403 extends DTO
{
    public UpdateForwardBounceResponse403Errors $errors;
}
