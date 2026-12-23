<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse400Errors;

final class UpdateForwardBounceResponse400 extends DTO
{
    public UpdateForwardBounceResponse400Errors $errors;
}
