<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardSpamResponse404Errors;

final class UpdateForwardSpamResponse404 extends DTO
{
    public UpdateForwardSpamResponse404Errors $errors;
}
