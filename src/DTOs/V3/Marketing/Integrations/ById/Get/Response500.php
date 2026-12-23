<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\FindIntegrationByIdResponse500Errors;

final class Response500 extends DTO
{
    public FindIntegrationByIdResponse500Errors $errors;
}
