<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIntegrationResponse400Errors;

final class DeleteIntegrationResponse400 extends DTO
{
    public DeleteIntegrationResponse400Errors $errors;
}
