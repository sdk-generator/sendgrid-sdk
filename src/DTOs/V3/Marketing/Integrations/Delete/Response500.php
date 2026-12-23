<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIntegrationResponse500Errors;

final class Response500 extends DTO
{
    public DeleteIntegrationResponse500Errors $errors;
}
