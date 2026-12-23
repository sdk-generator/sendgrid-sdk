<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ReverseDnsUsers;
use \SendGridSDK\DTOs\ReverseDns\ARecord;

final class ReverseDns extends DTO
{
    #[Required]
    public ARecord $a_record;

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
