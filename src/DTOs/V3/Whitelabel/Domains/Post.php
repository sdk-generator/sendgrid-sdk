<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Post extends DTO
{
    public bool $automatic_security;

    public string $custom_dkim_selector;

    public bool $custom_spf;

    public bool $default;

    #[Required]
    public string $domain;

    public Strings $ips;

    public string $region;

    public string $subdomain;

    public string $username;
}
