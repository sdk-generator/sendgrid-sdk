<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ScheduledSendsErrorResponseErrors;

final class ScheduledSendsErrorResponse extends DTO
{
    public ScheduledSendsErrorResponseErrors $errors;

    public string $id;
}
