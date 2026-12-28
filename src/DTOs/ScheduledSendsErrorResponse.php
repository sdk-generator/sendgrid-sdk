<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ScheduledSendsErrorResponse\Errors;

final class ScheduledSendsErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
