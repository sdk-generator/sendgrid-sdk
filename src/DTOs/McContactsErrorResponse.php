<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McContactsErrorResponse\Errors;

final class McContactsErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
