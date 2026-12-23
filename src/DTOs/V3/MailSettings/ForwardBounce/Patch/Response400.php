<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse400Errors;

final class Response400 extends DTO
{
    public UpdateForwardBounceResponse400Errors $errors;
}
