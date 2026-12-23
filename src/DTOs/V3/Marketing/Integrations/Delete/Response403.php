<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIntegrationResponse403Errors;

final class Response403 extends DTO
{
    public DeleteIntegrationResponse403Errors $errors;
}
