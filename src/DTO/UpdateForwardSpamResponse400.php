<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse400Errors;

final class UpdateForwardSpamResponse400 extends DTO
{
    public UpdateForwardSpamResponse400Errors $errors;
}
