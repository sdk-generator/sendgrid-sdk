<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\FindIntegrationByIdResponse403Errors;

final class FindIntegrationByIdResponse403 extends DTO
{
    public FindIntegrationByIdResponse403Errors $errors;
}
