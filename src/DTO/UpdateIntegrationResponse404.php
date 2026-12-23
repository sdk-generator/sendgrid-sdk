<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIntegrationResponse404Errors;

final class UpdateIntegrationResponse404 extends DTO
{
    public UpdateIntegrationResponse404Errors $errors;
}
