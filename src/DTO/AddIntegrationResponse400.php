<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIntegrationResponse400Errors;

final class AddIntegrationResponse400 extends DTO
{
    public AddIntegrationResponse400Errors $errors;
}
