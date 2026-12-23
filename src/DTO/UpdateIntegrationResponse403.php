<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIntegrationResponse403Errors;

final class UpdateIntegrationResponse403 extends DTO
{
    public UpdateIntegrationResponse403Errors $errors;
}
