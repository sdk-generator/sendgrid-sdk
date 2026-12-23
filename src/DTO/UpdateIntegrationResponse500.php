<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIntegrationResponse500Errors;

final class UpdateIntegrationResponse500 extends DTO
{
    public UpdateIntegrationResponse500Errors $errors;
}
