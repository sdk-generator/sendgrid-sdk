<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListAllAuthenticatedDomainWithUserResponse200ItemDnsMailCname extends DTO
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
