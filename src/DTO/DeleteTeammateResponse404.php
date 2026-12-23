<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteTeammateResponse404Errors;

final class DeleteTeammateResponse404 extends DTO
{
    public DeleteTeammateResponse404Errors $errors;
}
