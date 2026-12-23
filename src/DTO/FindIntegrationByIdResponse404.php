<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\FindIntegrationByIdResponse404Errors;

final class FindIntegrationByIdResponse404 extends DTO
{
    public FindIntegrationByIdResponse404Errors $errors;
}
