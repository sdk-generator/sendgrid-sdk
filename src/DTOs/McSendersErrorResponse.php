<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McSendersErrorResponse\Errors;

final class McSendersErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
