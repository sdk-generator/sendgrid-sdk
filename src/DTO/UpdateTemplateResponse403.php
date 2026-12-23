<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse403Errors;

final class UpdateTemplateResponse403 extends DTO
{
    public UpdateTemplateResponse403Errors $errors;
}
