<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse403Errors;

final class UpdateForwardBounceResponse403 extends DTO
{
    public UpdateForwardBounceResponse403Errors $errors;
}
