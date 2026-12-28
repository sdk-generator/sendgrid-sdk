<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\IntegrationNotFoundArray;

final class Response404 extends DTO
{
    public IntegrationNotFoundArray $errors;
}
