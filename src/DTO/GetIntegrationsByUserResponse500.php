<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIntegrationsByUserResponse500Errors;

final class GetIntegrationsByUserResponse500 extends DTO
{
    public GetIntegrationsByUserResponse500Errors $errors;
}
