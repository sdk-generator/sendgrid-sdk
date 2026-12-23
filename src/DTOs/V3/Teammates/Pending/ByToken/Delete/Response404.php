<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\Pending\ByToken\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeletePendingTeammateResponse404Errors;

final class Response404 extends DTO
{
    public DeletePendingTeammateResponse404Errors $errors;
}
