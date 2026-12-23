<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse401Errors;

final class Response401 extends DTO
{
    public UpdateForwardBounceResponse401Errors $errors;
}
