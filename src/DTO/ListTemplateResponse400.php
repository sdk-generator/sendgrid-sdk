<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateResponse400Errors;

final class ListTemplateResponse400 extends DTO
{
    public ListTemplateResponse400Errors $errors;
}
