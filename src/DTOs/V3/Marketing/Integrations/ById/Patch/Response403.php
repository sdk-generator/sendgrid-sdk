<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIntegrationResponse403Errors;

final class Response403 extends DTO
{
    public UpdateIntegrationResponse403Errors $errors;
}
