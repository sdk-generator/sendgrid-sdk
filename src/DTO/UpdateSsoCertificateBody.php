<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateSsoCertificateBody extends DTO
{
    public bool $enabled;

    public string $integration_id;

    public string $public_certificate;
}
