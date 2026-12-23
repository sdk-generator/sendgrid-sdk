<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse500Errors;

final class UpdateAccountStateResponse500 extends DTO
{
    public UpdateAccountStateResponse500Errors $errors;
}
