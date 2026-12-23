<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse403Errors;

final class UpdateForwardSpamResponse403 extends DTO
{
    public UpdateForwardSpamResponse403Errors $errors;
}
