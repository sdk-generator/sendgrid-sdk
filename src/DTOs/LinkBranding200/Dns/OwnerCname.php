<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\LinkBranding200\Dns;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\LinkBrandingType1;

#[Schema('{"properties":{"valid":{"allOf":[{"enum":[false,true]}]}}}')]
final class OwnerCname extends DTO
{
    #[Required]
    public string $data;

    #[Required]
    public string $host;

    public LinkBrandingType1 $type;

    #[Required]
    public bool $valid;
}
