<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIntegrationsByUserResponse200Result;

final class GetIntegrationsByUserResponse200 extends DTO
{
    public GetIntegrationsByUserResponse200Result $result;
}
