<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\McSendersErrorResponseErrors;

final class McSendersErrorResponse extends DTO
{
    public McSendersErrorResponseErrors $errors;

    public string $id;
}
