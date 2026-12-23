<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIntegrationResponse400Errors;

final class Response400 extends DTO
{
    public AddIntegrationResponse400Errors $errors;
}
