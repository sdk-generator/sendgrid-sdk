<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\NullableMixeds;
use \SendGridSDK\DTOs\AuthenticatedDomainSpf\Dns;

final class AuthenticatedDomainSpf extends DTO
{
    #[Required]
    public bool $automatic_security;

    #[Required]
    public bool $custom_spf;

    #[Required]
    public bool $default;

    #[Required]
    public Dns $dns;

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
