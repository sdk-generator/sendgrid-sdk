<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\AuthenticatedDomainSpf\Dns;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SubdomainSpf extends DTO
{
    #[Required]
    public string $data;

    #[Required]
    public string $host;

    #[Required]
    public string $type;

    #[Required]
    public bool $valid;
}
