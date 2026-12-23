<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\ForwardSpam\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse401Errors;

final class Response401 extends DTO
{
    public UpdateForwardSpamResponse401Errors $errors;
}
