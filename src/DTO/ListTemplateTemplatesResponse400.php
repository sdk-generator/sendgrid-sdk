<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateTemplatesResponse400Errors;

final class ListTemplateTemplatesResponse400 extends DTO
{
    public ListTemplateTemplatesResponse400Errors $errors;
}
