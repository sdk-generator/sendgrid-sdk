<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\LinkBranding200\Dns;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\LinkBrandingType;

#[Schema('{"properties":{"valid":{"allOf":[{"enum":[false,true]}]}}}')]
final class DomainCname extends DTO
{
    #[Required]
    public string $data;

    #[Required]
    public string $host;

    #[Required]
    public LinkBrandingType $type;

    #[Required]
    public bool $valid;
}
