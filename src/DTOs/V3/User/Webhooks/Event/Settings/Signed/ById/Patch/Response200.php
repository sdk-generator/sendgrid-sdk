<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Event\Settings\Signed\ById\Patch;

use \SDKRuntime\Models\DTO;

final class Response200 extends DTO
{
    public string $id;

    public string $public_key;
}
