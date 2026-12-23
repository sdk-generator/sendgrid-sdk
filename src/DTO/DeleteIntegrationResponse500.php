<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIntegrationResponse500Errors;

final class DeleteIntegrationResponse500 extends DTO
{
    public DeleteIntegrationResponse500Errors $errors;
}
