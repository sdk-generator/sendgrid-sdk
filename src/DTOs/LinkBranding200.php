<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\DTOs\LinkBranding200\Dns;

#[Schema('{"properties":{"default":{"allOf":[{"enum":[false,true]}]},"legacy":{"allOf":[{"enum":[false,true]}]},"valid":{"allOf":[{"enum":[false,true]}]}}}')]
final class LinkBranding200 extends DTO
{
    #[Required]
    public bool $default;

    #[Required]
    public Dns $dns;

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
