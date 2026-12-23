<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse401Errors;

final class UpdateTemplateResponse401 extends DTO
{
    public UpdateTemplateResponse401Errors $errors;
}
