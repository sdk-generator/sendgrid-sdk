<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\WebhooksErrorResponse\Errors;

final class WebhooksErrorResponse extends DTO
{
    public Errors $errors;

    public string $id;
}
