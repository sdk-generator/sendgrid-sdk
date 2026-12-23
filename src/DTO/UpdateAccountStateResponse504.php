<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse504Errors;

final class UpdateAccountStateResponse504 extends DTO
{
    public UpdateAccountStateResponse504Errors $errors;
}
