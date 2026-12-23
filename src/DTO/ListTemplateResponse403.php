<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse403Errors;

final class ListTemplateResponse403 extends DTO
{
    public ListTemplateResponse403Errors $errors;
}
