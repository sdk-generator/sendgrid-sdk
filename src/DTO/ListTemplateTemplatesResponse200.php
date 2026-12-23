<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListTemplateTemplatesResponse200Result;

final class ListTemplateTemplatesResponse200 extends DTO
{
    public TemplatesMetadata $_metadata;

    public ListTemplateTemplatesResponse200Result $result;
}
