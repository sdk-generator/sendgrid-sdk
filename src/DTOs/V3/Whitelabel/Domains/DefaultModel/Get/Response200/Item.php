<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Whitelabel\Domains\DefaultModel\Get\Response200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;
use \SendGridSDK\Collections\V3\Whitelabel\Domains\DefaultModel\Get\Response200\Item\Subusers;
use \SendGridSDK\DTOs\V3\Whitelabel\Domains\DefaultModel\Get\Response200\Item\Dns;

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

    public int $last_validation_attempt_at;

    #[Required]
    public bool $legacy;

    #[Required]
    public string $subdomain;

    public Subusers $subusers;

    #[Required]
    public float $user_id;

    #[Required]
    public string $username;

    #[Required]
    public bool $valid;
}
