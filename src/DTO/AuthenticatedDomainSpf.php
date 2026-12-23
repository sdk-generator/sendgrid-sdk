<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\NullableMixeds;

final class AuthenticatedDomainSpf extends DTO
{
    #[Required]
    public bool $automatic_security;

    #[Required]
    public bool $custom_spf;

    #[Required]
    public bool $default;

    #[Required]
    public AuthenticatedDomainSpfDns $dns;

    #[Required]
    public string $domain;

    #[Required]
    public int $id;

    #[Required]
    public NullableMixeds $ips;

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
