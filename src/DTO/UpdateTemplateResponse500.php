<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse500Errors;

final class UpdateTemplateResponse500 extends DTO
{
    public UpdateTemplateResponse500Errors $errors;
}
