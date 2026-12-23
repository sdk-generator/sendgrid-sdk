<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\VerifiedSendersErrorResponseErrors;

final class VerifiedSendersErrorResponse extends DTO
{
    public VerifiedSendersErrorResponseErrors $errors;

    public string $id;
}
