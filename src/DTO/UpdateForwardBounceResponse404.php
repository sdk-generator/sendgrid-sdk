<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateForwardBounceResponse404Errors;

final class UpdateForwardBounceResponse404 extends DTO
{
    public UpdateForwardBounceResponse404Errors $errors;
}
