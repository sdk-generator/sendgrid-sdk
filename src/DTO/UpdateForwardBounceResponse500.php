<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse500Errors;

final class UpdateForwardBounceResponse500 extends DTO
{
    public UpdateForwardBounceResponse500Errors $errors;
}
