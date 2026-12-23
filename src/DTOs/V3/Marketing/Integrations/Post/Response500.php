<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIntegrationResponse500Errors;

final class Response500 extends DTO
{
    public AddIntegrationResponse500Errors $errors;
}
