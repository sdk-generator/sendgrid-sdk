<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EnforcedTlsErrorResponseErrors;

final class EnforcedTlsErrorResponse extends DTO
{
    public EnforcedTlsErrorResponseErrors $errors;

    public string $id;
}
