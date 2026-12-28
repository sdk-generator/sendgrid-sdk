<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\ById\Patch\Response400\Errors;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $id;

    public string $message;

    public string $url;
}
