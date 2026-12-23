<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIntegrationsByUserResponse403Errors;

final class GetIntegrationsByUserResponse403 extends DTO
{
    public GetIntegrationsByUserResponse403Errors $errors;
}
