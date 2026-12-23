<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Sso\Certificates\ByCertId;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public bool $enabled;

    public string $integration_id;

    public string $public_certificate;
}
