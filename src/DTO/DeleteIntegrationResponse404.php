<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIntegrationResponse404Errors;

final class DeleteIntegrationResponse404 extends DTO
{
    public DeleteIntegrationResponse404Errors $errors;
}
