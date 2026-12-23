<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTeammateResponse400Errors;

final class UpdateTeammateResponse400 extends DTO
{
    public UpdateTeammateResponse400Errors $errors;
}
