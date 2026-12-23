<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse500Errors;

final class UpdateForwardSpamResponse500 extends DTO
{
    public UpdateForwardSpamResponse500Errors $errors;
}
