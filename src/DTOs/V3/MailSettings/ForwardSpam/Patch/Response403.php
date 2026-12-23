<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse403Errors;

final class Response403 extends DTO
{
    public UpdateForwardSpamResponse403Errors $errors;
}
