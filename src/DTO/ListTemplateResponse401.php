<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse401Errors;

final class ListTemplateResponse401 extends DTO
{
    public ListTemplateResponse401Errors $errors;
}
