<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIntegrationResponse403Errors;

final class DeleteIntegrationResponse403 extends DTO
{
    public DeleteIntegrationResponse403Errors $errors;
}
