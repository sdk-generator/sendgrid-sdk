<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTemplateResponse404Errors;

final class UpdateTemplateResponse404 extends DTO
{
    public UpdateTemplateResponse404Errors $errors;
}
