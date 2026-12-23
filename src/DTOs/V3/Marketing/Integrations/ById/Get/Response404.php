<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\FindIntegrationByIdResponse404Errors;

final class Response404 extends DTO
{
    public FindIntegrationByIdResponse404Errors $errors;
}
