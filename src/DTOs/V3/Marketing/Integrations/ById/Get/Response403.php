<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\FindIntegrationByIdResponse403Errors;

final class Response403 extends DTO
{
    public FindIntegrationByIdResponse403Errors $errors;
}
