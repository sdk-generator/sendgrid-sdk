<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\FindIntegrationByIdResponse500Errors;

final class FindIntegrationByIdResponse500 extends DTO
{
    public FindIntegrationByIdResponse500Errors $errors;
}
