<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Enums\Verdict;

final class ValidateEmailResponse200Result extends DTO
{
    #[Required]
    public ValidateEmailResponse200ResultChecks $checks;

    #[Required]
    public string $email;

    #[Required]
    public string $host;

    #[Required]
    public string $ip_address;

    #[Required]
    public string $local;

    #[Required]
    public float $score;

    public string $source;

    public string $suggestion;

    #[Required]
    public Verdict $verdict;
}
