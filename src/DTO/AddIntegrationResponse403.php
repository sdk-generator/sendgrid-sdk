<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIntegrationResponse403Errors;

final class AddIntegrationResponse403 extends DTO
{
    public AddIntegrationResponse403Errors $errors;
}
