<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\WebhooksErrorResponseErrors;

final class WebhooksErrorResponse extends DTO
{
    public WebhooksErrorResponseErrors $errors;

    public string $id;
}
