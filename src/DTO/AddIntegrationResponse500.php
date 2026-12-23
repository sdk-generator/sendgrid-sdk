<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIntegrationResponse500Errors;

final class AddIntegrationResponse500 extends DTO
{
    public AddIntegrationResponse500Errors $errors;
}
