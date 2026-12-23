<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class AuthenticatedDomain extends DTO
{
    #[Required]
    public bool $automatic_security;

    #[Required]
    public bool $custom_spf;

    #[Required]
    public bool $default;

    #[Required]
    public AuthenticatedDomainDns $dns;

    #[Required]
    public string $domain;

    #[Required]
    public float $id;

    #[Required]
    public Strings $ips;

    #[Required]
    public bool $legacy;

    #[Required]
    public string $subdomain;

    #[Required]
    public float $user_id;

    #[Required]
    public string $username;

    #[Required]
    public bool $valid;
}
