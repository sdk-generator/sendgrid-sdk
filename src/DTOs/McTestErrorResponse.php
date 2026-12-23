<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McTestErrorResponseErrors;

final class McTestErrorResponse extends DTO
{
    public McTestErrorResponseErrors $errors;

    public string $id;
}
