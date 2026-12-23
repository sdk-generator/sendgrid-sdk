<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Templates\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateTemplatesResponse400Errors;

final class Response400 extends DTO
{
    public ListTemplateTemplatesResponse400Errors $errors;
}
