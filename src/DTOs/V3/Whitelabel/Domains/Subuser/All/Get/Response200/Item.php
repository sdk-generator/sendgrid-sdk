<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\Subuser\All\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\Subuser\All\Get\Response200\Item\Dns;

final class Item extends DTO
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
