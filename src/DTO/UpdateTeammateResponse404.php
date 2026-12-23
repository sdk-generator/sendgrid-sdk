<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTeammateResponse404Errors;

final class UpdateTeammateResponse404 extends DTO
{
    public UpdateTeammateResponse404Errors $errors;
}
