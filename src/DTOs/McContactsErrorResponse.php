<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McContactsErrorResponseErrors;

final class McContactsErrorResponse extends DTO
{
    public McContactsErrorResponseErrors $errors;

    public string $id;
}
