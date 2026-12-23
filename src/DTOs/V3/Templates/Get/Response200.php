<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Templates\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateTemplatesResponse200Result;
use \SendGridSDK\DTOs\TemplatesMetadata;

final class Response200 extends DTO
{
    public TemplatesMetadata $_metadata;

    public ListTemplateTemplatesResponse200Result $result;
}
