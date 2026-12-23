<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse401Errors;

final class UpdateAccountStateResponse401 extends DTO
{
    public UpdateAccountStateResponse401Errors $errors;
}
