<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAccountStateResponse503Errors;

final class UpdateAccountStateResponse503 extends DTO
{
    public UpdateAccountStateResponse503Errors $errors;
}
