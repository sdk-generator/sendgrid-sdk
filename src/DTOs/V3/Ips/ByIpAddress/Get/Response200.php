<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\ByIpAddress\Get;

use \SDKRuntime\Attributes\{NullableField, Required};
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response200 extends DTO
{
    #[Required]
    public string $ip;

    #[Required]
    public Strings $pools;

    #[Required]
    public string $rdns;

    #[Required, NullableField]
    public ?int $start_date;

    #[Required]
    public Strings $subusers;

    #[Required]
    public bool $warmup;

    #[Required]
    public bool $whitelabeled;
}
