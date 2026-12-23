<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse400Errors;

final class UpdateTemplateResponse400 extends DTO
{
    public UpdateTemplateResponse400Errors $errors;
}
