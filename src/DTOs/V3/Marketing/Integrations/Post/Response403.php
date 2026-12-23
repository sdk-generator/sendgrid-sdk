<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIntegrationResponse403Errors;

final class Response403 extends DTO
{
    public AddIntegrationResponse403Errors $errors;
}
