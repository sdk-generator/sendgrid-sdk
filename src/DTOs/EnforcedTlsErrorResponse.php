<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EnforcedTlsErrorResponse\Errors;

final class EnforcedTlsErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
