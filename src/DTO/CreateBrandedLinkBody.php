<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\LinkBrandingRegion;

#[Schema('{"properties":{"default":{"allOf":[{"enum":[false,true]}]}}}')]
final class CreateBrandedLinkBody extends DTO
{
    public bool $default;

    #[Required]
    public string $domain;

    public LinkBrandingRegion $region;

    public string $subdomain;
}
