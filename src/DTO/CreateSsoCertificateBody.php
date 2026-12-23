<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateSsoCertificateBody extends DTO
{
    public bool $enabled;

    #[Required]
    public string $integration_id;

    #[Required]
    public string $public_certificate;
}
