<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\VerifiedSendersErrorResponse\Errors;

final class VerifiedSendersErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
