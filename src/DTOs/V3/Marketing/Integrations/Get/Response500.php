<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIntegrationsByUserResponse500Errors;

final class Response500 extends DTO
{
    public GetIntegrationsByUserResponse500Errors $errors;
}
