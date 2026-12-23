<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIntegrationResponse404Errors;

final class Response404 extends DTO
{
    public UpdateIntegrationResponse404Errors $errors;
}
