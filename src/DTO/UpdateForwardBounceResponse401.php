<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse401Errors;

final class UpdateForwardBounceResponse401 extends DTO
{
    public UpdateForwardBounceResponse401Errors $errors;
}
