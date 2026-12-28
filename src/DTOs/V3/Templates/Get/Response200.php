<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Templates\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\TransactionalTemplatesTemplateLeanArray;
use \SendGridSDK\DTOs\TemplatesMetadata;

final class Response200 extends DTO
{
    public TemplatesMetadata $_metadata;

    public TransactionalTemplatesTemplateLeanArray $result;
}
