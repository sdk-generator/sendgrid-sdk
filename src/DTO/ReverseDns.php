<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ReverseDnsUsers;

final class ReverseDns extends DTO
{
    #[Required]
    public ReverseDnsARecord $a_record;

    #[Required]
    public string $domain;

    #[Required]
    public int $id;

    #[Required]
    public string $ip;

    public int $last_validation_attempt_at;

    #[Required]
    public bool $legacy;

    #[Required]
    public string $rdns;

    public string $subdomain;

    #[Required]
    public ReverseDnsUsers $users;

    #[Required]
    public bool $valid;
}
