<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"default":{"allOf":[{"enum":[false,true]}]},"legacy":{"allOf":[{"enum":[false,true]}]},"valid":{"allOf":[{"enum":[false,true]}]}}}')]
final class LinkBranding200 extends DTO
{
    #[Required]
    public bool $default;

    #[Required]
    public LinkBranding200Dns $dns;

    #[Required]
    public string $domain;

    #[Required]
    public int $id;

    #[Required]
    public bool $legacy;

    public string $subdomain;

    #[Required]
    public int $user_id;

    #[Required]
    public string $username;

    #[Required]
    public bool $valid;
}
