<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIntegrationsByUserResponse403Errors;

final class Response403 extends DTO
{
    public GetIntegrationsByUserResponse403Errors $errors;
}
