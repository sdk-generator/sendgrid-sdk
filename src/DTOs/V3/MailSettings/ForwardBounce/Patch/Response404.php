<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardBounce\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse404Errors;

final class Response404 extends DTO
{
    public UpdateForwardBounceResponse404Errors $errors;
}
