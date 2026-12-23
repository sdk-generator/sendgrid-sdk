<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse401Errors;

final class UpdateForwardSpamResponse401 extends DTO
{
    public UpdateForwardSpamResponse401Errors $errors;
}
