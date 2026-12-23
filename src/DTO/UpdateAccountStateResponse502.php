<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse502Errors;

final class UpdateAccountStateResponse502 extends DTO
{
    public UpdateAccountStateResponse502Errors $errors;
}
