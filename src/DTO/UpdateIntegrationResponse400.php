<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIntegrationResponse400Errors;

final class UpdateIntegrationResponse400 extends DTO
{
    public UpdateIntegrationResponse400Errors $errors;
}
