<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIntegrationResponse404Errors;

final class Response404 extends DTO
{
    public DeleteIntegrationResponse404Errors $errors;
}
