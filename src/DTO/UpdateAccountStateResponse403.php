<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse403Errors;

final class UpdateAccountStateResponse403 extends DTO
{
    public UpdateAccountStateResponse403Errors $errors;
}
