<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeletePendingTeammateResponse404Errors;

final class DeletePendingTeammateResponse404 extends DTO
{
    public DeletePendingTeammateResponse404Errors $errors;
}
